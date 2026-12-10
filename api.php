<?php
declare(strict_types=1);

/*
 * JOCARSA | CURRÍCULO ↔ PROYECTOS
 *
 * - Real directory tree
 * - Maximum 3 directory levels
 * - SQLite project persistence
 * - Legacy Markdown migration
 * - Permanent directory/project mapping
 * - AJAX inline editing
 */

$folderRoot = __DIR__;
$mdFile = __DIR__ . '/proyectos.md';
$dbFile = __DIR__ . '/proyectos.sqlite';

// Maximum number of directory levels to index.
$maxDepth = 3;

/* =========================================================
   UTILITIES
   ========================================================= */

function h($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function normalizedFolderName(string $name): string {
    $name = preg_replace(
        '/^\s*\d+\s*[-._) ]+\s*/u',
        '',
        $name
    );

    $name = mb_strtolower(trim($name), 'UTF-8');

    $ascii = iconv(
        'UTF-8',
        'ASCII//TRANSLIT//IGNORE',
        $name
    );

    if ($ascii !== false) {
        $name = strtolower($ascii);
    }

    return trim(
        preg_replace('/[^a-z0-9]+/i', ' ', $name)
    );
}

function nodeKey(array $path): string {
    return hash('sha256', implode(' > ', $path));
}

function normalizedPath(array $path): string {
    return implode(
        '/',
        array_map('normalizedFolderName', $path)
    );
}

function colorData(
    float $start,
    float $size,
    int $i,
    int $count
): array {
    $slice = $size / max(1, $count);
    $s = $start + $i * $slice;
    $h = fmod($s + $slice / 2 + 360, 360);

    return [$s, $slice, $h];
}

/* =========================================================
   DATABASE
   ========================================================= */

ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
if (!is_file($dbFile)) throw new RuntimeException('No existe proyectos.sqlite');
if (!is_writable(__DIR__)) throw new RuntimeException('El directorio no permite escritura al usuario PHP (JSON y journal SQLite)');
if (is_file($dbFile) && !is_writable($dbFile)) throw new RuntimeException('proyectos.sqlite no permite escritura al usuario PHP');
$db = new PDO('sqlite:' . $dbFile);

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$db->exec("PRAGMA busy_timeout=10000");
$lock = fopen(__DIR__.'/.curriculo.lock','c');
if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('No se pudo bloquear la escritura');
$db->exec("
    CREATE TABLE IF NOT EXISTS proyectos (
        node_key TEXT PRIMARY KEY,
        titulo TEXT NOT NULL DEFAULT '',
        descripcion TEXT NOT NULL DEFAULT '',
        estado TEXT NOT NULL DEFAULT 'pendiente',
        actualizado TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS carpetas_proyectos (
        ruta TEXT PRIMARY KEY,
        node_key TEXT NOT NULL,
        actualizado TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

$db->exec("
    CREATE INDEX IF NOT EXISTS idx_carpetas_node_key
    ON carpetas_proyectos(node_key)
");

/* =========================================================
   LEGACY MARKDOWN MIGRATION
   ========================================================= */

function parseMarkdownTree(string $file): array {
    if (!is_file($file) || !is_readable($file)) {
        return [];
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES);

    $root = [
        'title' => 'ROOT',
        'children' => []
    ];

    $stack = [];
    $stack[] = &$root;

    foreach ($lines as $line) {
        if (!preg_match(
            '/^(\s*)-\s*(.+?)\s*$/u',
            $line,
            $m
        )) {
            continue;
        }

        $spaces = strlen(
            str_replace("\t", '    ', $m[1])
        );

        $level = intdiv($spaces, 4);
        $title = trim($m[2]);

        if ($title === '') {
            continue;
        }

        $node = [
            'title' => $title,
            'children' => []
        ];

        while (count($stack) > $level + 1) {
            array_pop($stack);
        }

        $parent = &$stack[count($stack) - 1];
        $parent['children'][] = $node;

        $idx = count($parent['children']) - 1;
        $stack[] = &$parent['children'][$idx];

        unset($parent);
    }

    return $root['children'];
}

function indexMarkdownTree(
    array $nodes,
    array $path = [],
    array &$index = []
): array {
    foreach ($nodes as $node) {
        $current = [...$path, $node['title']];
        $lookup = normalizedPath($current);

        if (!isset($index[$lookup])) {
            $index[$lookup] = nodeKey($current);
        }

        indexMarkdownTree(
            $node['children'],
            $current,
            $index
        );
    }

    return $index;
}

/* =========================================================
   REAL DIRECTORY TREE — MAXIMUM 3 LEVELS
   ========================================================= */

function readFolderTree(
    string $directory,
    int $depth = 0,
    int $maxDepth = 3
): array {

    /*
     * depth = 0 -> read level 1
     * depth = 1 -> read level 2
     * depth = 2 -> read level 3
     * depth = 3 -> STOP
     */

    if ($depth >= $maxDepth) {
        return [];
    }

    $excluded = [
        '.git',
        '.svn',
        '.idea',
        '.vscode',
        'node_modules',
        'vendor',
        '__pycache__',
        'venv',
        '.venv',
        'dist',
        'build'
    ];

    if (!is_dir($directory) || !is_readable($directory)) {
        return [];
    }

    $folders = [];

    foreach (new DirectoryIterator($directory) as $entry) {
        if (
            $entry->isDot() ||
            !$entry->isDir() ||
            $entry->isLink()
        ) {
            continue;
        }

        $name = $entry->getFilename();

        if (
            in_array($name, $excluded, true) ||
            str_starts_with($name, '.')
        ) {
            continue;
        }

        $folders[] = [
            'title' => $name,
            'children' => readFolderTree(
                $entry->getPathname(),
                $depth + 1,
                $maxDepth
            )
        ];
    }

    usort(
        $folders,
        fn($a, $b) => strnatcasecmp(
            $a['title'],
            $b['title']
        )
    );

    return $folders;
}

/* =========================================================
   PERMANENT DIRECTORY / PROJECT MAPPINGS
   ========================================================= */

function loadFolderMappings(PDO $db): array {
    $mappings = [];

    foreach (
        $db->query(
            "SELECT ruta, node_key FROM carpetas_proyectos"
        ) as $row
    ) {
        $mappings[$row['ruta']] = $row['node_key'];
    }

    return $mappings;
}

function assignFolderKeys(
    array $nodes,
    array $path,
    array $markdownIndex,
    array &$mappings,
    PDO $db
): array {
    $result = [];

    $insert = $db->prepare("
        INSERT INTO carpetas_proyectos
            (ruta, node_key, actualizado)
        VALUES (?, ?, CURRENT_TIMESTAMP)
        ON CONFLICT(ruta) DO NOTHING
    ");

    foreach ($nodes as $node) {
        $current = [...$path, $node['title']];

        $relativePath = implode('/', $current);
        $lookup = normalizedPath($current);

        /*
         * Priority:
         * 1. Existing SQLite mapping
         * 2. Matching Markdown entry
         * 3. New folder key
         */

        $key = $mappings[$relativePath]
            ?? $markdownIndex[$lookup]
            ?? nodeKey($current);

        if (!isset($mappings[$relativePath])) {
            $insert->execute([
                $relativePath,
                $key
            ]);

            $mappings[$relativePath] = $key;
        }

        $node['key'] = $key;

        $node['children'] = assignFolderKeys(
            $node['children'],
            $current,
            $markdownIndex,
            $mappings,
            $db
        );

        $result[] = $node;
    }

    return $result;
}

/* =========================================================
   FOLDER URL
   ========================================================= */

/* Latest file modification within a folder and its descendants.
   No database changes or writes are required. */
function latestFolderFileMtime(string $directory): ?int {
    if (!is_dir($directory) || !is_readable($directory)) return null;
    $latest = null;
    $excluded = ['.git', '.svn', '.idea', '.vscode', 'node_modules', 'vendor', '__pycache__', 'venv', '.venv', 'dist', 'build'];
    try {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveCallbackFilterIterator(
                new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
                static function (SplFileInfo $item) use ($excluded): bool {
                    if ($item->isLink()) return false;
                    if ($item->isDir()) return !in_array($item->getFilename(), $excluded, true) && !str_starts_with($item->getFilename(), '.');
                    return $item->isFile();
                }
            ),
            RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($iterator as $file) {
            try {
                $mtime = $file->getMTime();
                if ($latest === null || $mtime > $latest) $latest = $mtime;
            } catch (Throwable $e) { /* Ignore inaccessible files. */ }
        }
    } catch (Throwable $e) { /* Ignore inaccessible directories. */ }
    return ($latest !== null && $latest >= strtotime('2026-09-01 00:00:00')) ? $latest : null;
}

function folderInfo(array $path): ?array {
    global $folderRoot;

    $directory = $folderRoot;

    foreach ($path as $segment) {
        $directory .= DIRECTORY_SEPARATOR . $segment;

        if (!is_dir($directory)) {
            return null;
        }
    }

    return [
        'url' => './' . implode(
            '/',
            array_map('rawurlencode', $path)
        ) . '/',
        'name' => end($path)
    ];
}



$db->exec("CREATE TABLE IF NOT EXISTS actividades (node_key TEXT NOT NULL, tipo TEXT NOT NULL CHECK(tipo IN ('ejercicios','proyectos')), evaluacion INTEGER NOT NULL CHECK(evaluacion BETWEEN 1 AND 3), titulo TEXT NOT NULL DEFAULT '', descripcion TEXT NOT NULL DEFAULT '', estado TEXT NOT NULL DEFAULT 'pendiente', actualizado TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(node_key,tipo,evaluacion))");
$db->exec("CREATE TABLE IF NOT EXISTS migraciones (nombre TEXT PRIMARY KEY)");
$db->exec("CREATE TABLE IF NOT EXISTS preferencias_nodo (node_key TEXT PRIMARY KEY, tipo TEXT NOT NULL CHECK(tipo IN ('ejercicios','proyectos')), evaluacion INTEGER NOT NULL CHECK(evaluacion BETWEEN 1 AND 3))");
$db->beginTransaction();
if (!$db->query("SELECT 1 FROM migraciones WHERE nombre='actividades_v1'")->fetchColumn()) {
 $db->exec("INSERT OR IGNORE INTO actividades SELECT node_key,'ejercicios',1,titulo,descripcion,estado,actualizado FROM proyectos");
 $db->exec("INSERT INTO migraciones VALUES ('actividades_v1')");
}
$db->exec("CREATE TABLE IF NOT EXISTS nodos_chips (node_key TEXT PRIMARY KEY, titulo TEXT NOT NULL, tipos TEXT NOT NULL, evaluaciones TEXT NOT NULL)");
if (!$db->query("SELECT 1 FROM migraciones WHERE nombre='chips_v1'")->fetchColumn()) {
 $rows=$db->query("SELECT * FROM actividades ORDER BY actualizado DESC")->fetchAll(PDO::FETCH_ASSOC);
 $prefs=$db->query("SELECT * FROM preferencias_nodo")->fetchAll(PDO::FETCH_ASSOC);
 $merged=[];
 foreach(array_merge($rows,$prefs) as $r){$k=$r['node_key']; if(!isset($merged[$k]))$merged[$k]=['titles'=>[],'types'=>[],'terms'=>[]]; $m=&$merged[$k]; $m['types'][]=$r['tipo'];$m['terms'][]=(int)$r['evaluacion'];if(trim($r['titulo']??'')!=='')$m['titles'][]=$r['titulo'];unset($m);}
 $st=$db->prepare('INSERT OR IGNORE INTO nodos_chips VALUES(?,?,?,?)');
 foreach($merged as $k=>$m)$st->execute([$k,implode(' | ',array_unique($m['titles'])),json_encode(array_values(array_unique($m['types']))),json_encode(array_values(array_unique($m['terms'])))]);
 $db->exec("INSERT INTO migraciones VALUES ('chips_v1')");
}
$mappings=loadFolderMappings($db);
$tree=assignFolderKeys(readFolderTree($folderRoot,0,$maxDepth),[],indexMarkdownTree(parseMarkdownTree($mdFile)),$mappings,$db);

$keys=[];
function decorate(array $nodes,array $path=[],float $start=0,float $size=360,int $depth=0): array {
 global $keys,$folderRoot;
 foreach($nodes as $i=>&$n){
  $p=[...$path,$n['title']]; $keys[$n['key']]=true;
  [$s,$slice,$hue]=colorData($start,$size,$i,count($nodes));
  $n['hue']=$hue; $n['url']=folderInfo($p)['url'];
  $mtime=latestFolderFileMtime($folderRoot.'/'.implode('/',$p));
  $n['date']=$mtime===null?null:date('d/m/Y H:i',$mtime);
  $n['children']=decorate($n['children'],$p,$s,$slice,$depth+1);
 } unset($n); return $nodes;
}
$tree=decorate($tree);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $v=json_decode(file_get_contents('php://input'),true,512,JSON_THROW_ON_ERROR);
 $key=$v['node_key']??''; $title=$v['titulo']??null; $types=$v['tipos']??null; $terms=$v['evaluaciones']??null;
 if(!is_string($key)||!isset($keys[$key])||!is_string($title)||strlen($title)>20000||!is_array($types)||!is_array($terms)||array_diff($types,['ejercicios','proyectos'])||array_diff($terms,[1,2,3])) { $db->rollBack(); http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Datos no válidos']); exit; }
 $types=array_values(array_unique($types));$terms=array_values(array_unique(array_map('intval',$terms)));
 $st=$db->prepare('INSERT INTO nodos_chips VALUES(?,?,?,?) ON CONFLICT(node_key) DO UPDATE SET titulo=excluded.titulo,tipos=excluded.tipos,evaluaciones=excluded.evaluaciones');
 $st->execute([$key,$title,json_encode($types),json_encode($terms)]);
} elseif ($_SERVER['REQUEST_METHOD']!=='GET') { $db->rollBack(); http_response_code(405); exit; }
$activities=$db->query('SELECT * FROM actividades')->fetchAll(PDO::FETCH_ASSOC);
$preferences=$db->query('SELECT * FROM preferencias_nodo')->fetchAll(PDO::FETCH_ASSOC);
$chips=$db->query('SELECT * FROM nodos_chips')->fetchAll(PDO::FETCH_ASSOC);
foreach($chips as &$c){$c['tipos']=json_decode($c['tipos'],true);$c['evaluaciones']=json_decode($c['evaluaciones'],true);}unset($c);

// Include explicit empty classifications for every active node.
$known=array_fill_keys(array_column($chips,'node_key'),true);
foreach($keys as $key=>$_) if(!isset($known[$key])) $chips[]=['node_key'=>$key,'titulo'=>'','tipos'=>[],'evaluaciones'=>[]];
$data=json_encode(['schema_version'=>2,'generated_at'=>gmdate('c'),'tree'=>$tree,'activities'=>$activities,'preferences'=>$preferences,'chips'=>$chips],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE|JSON_THROW_ON_ERROR);
$tmp=tempnam(__DIR__,'.data-');
if ($tmp===false || file_put_contents($tmp,$data)!==strlen($data) || !chmod($tmp,0644)) throw new RuntimeException('No se pudo preparar JSON');
$db->commit();
if (!rename($tmp,__DIR__.'/data.json')) throw new RuntimeException('SQLite guardado, JSON pendiente; recarga para regenerarlo');
echo json_encode(['ok'=>true,'writable'=>true,'snapshot'=>json_decode($data,true)]);
} catch(Throwable $e) { if(isset($db)&&$db->inTransaction())$db->rollBack(); if(isset($tmp)&&is_string($tmp)&&is_file($tmp)) @unlink($tmp); error_log($e->getMessage()); http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Error de persistencia o publicación JSON: '.$e->getMessage()]); }
