BEGIN TRANSACTION;

INSERT INTO tareas (nombre, inicio, final, color, categoria) VALUES

-- 1. BÚSQUEDA DE INFORMACIÓN

('Identificar empresas representativas',
 '2026-09-10', '2026-09-18',
 '#3498db', 'Búsqueda de información'),

('Estructura de las empresas',
 '2026-09-16', '2026-09-25',
 '#3498db', 'Búsqueda de información'),

('Características de los departamentos',
 '2026-09-21', '2026-10-02',
 '#3498db', 'Búsqueda de información'),

('Funciones de cada departamento',
 '2026-09-28', '2026-10-08',
 '#3498db', 'Búsqueda de información'),

('Evaluación del volumen de negocio',
 '2026-10-05', '2026-10-16',
 '#3498db', 'Búsqueda de información'),

('Estrategia para dar respuesta a las demandas',
 '2026-10-13', '2026-10-23',
 '#3498db', 'Búsqueda de información'),

('Valoración de recursos humanos y materiales',
 '2026-10-19', '2026-10-30',
 '#3498db', 'Búsqueda de información'),

('Realización de seguimiento',
 '2026-10-26', '2026-11-06',
 '#3498db', 'Búsqueda de información'),

('Desarrollo sostenible',
 '2026-11-02', '2026-11-10',
 '#3498db', 'Búsqueda de información'),

('Conexión intermodular',
 '2026-11-05', '2026-11-13',
 '#3498db', 'Búsqueda de información'),


-- 2. SELECCIÓN DE UN SERVICIO O PRODUCTO

('Identificar las necesidades',
 '2026-11-16', '2026-11-24',
 '#27ae60', 'Selección de un servicio o producto'),

('Plantear posibles soluciones',
 '2026-11-20', '2026-11-30',
 '#27ae60', 'Selección de un servicio o producto'),

('Información relativa a las soluciones',
 '2026-11-25', '2026-12-04',
 '#27ae60', 'Selección de un servicio o producto'),

('Aspectos innovadores',
 '2026-12-01', '2026-12-11',
 '#27ae60', 'Selección de un servicio o producto'),

('Estudio de viabilidad técnica',
 '2026-12-09', '2026-12-18',
 '#27ae60', 'Selección de un servicio o producto'),

('Partes del proyecto',
 '2026-12-14', '2026-12-22',
 '#27ae60', 'Selección de un servicio o producto'),

('Recursos materiales y humanos necesarios',
 '2027-01-07', '2027-01-15',
 '#27ae60', 'Selección de un servicio o producto'),

('Realización de presupuestos económicos',
 '2027-01-11', '2027-01-22',
 '#27ae60', 'Selección de un servicio o producto'),

('Documentación para el diseño',
 '2027-01-18', '2027-01-29',
 '#27ae60', 'Selección de un servicio o producto'),

('Aspectos sobre la calidad del proyecto',
 '2027-01-25', '2027-02-04',
 '#27ae60', 'Selección de un servicio o producto'),

('Presentación en público de las ideas más relevantes',
 '2027-02-05', '2027-02-05',
 '#27ae60', 'Selección de un servicio o producto'),


-- 3. PROPUESTA DE EMPRESA SPIN OFF

('Temporalización de las secuencias de las actividades',
 '2027-02-08', '2027-02-12',
 '#e67e22', 'Propuesta de empresa spin off'),

('Determinación de recursos y logística de cada actividad',
 '2027-02-10', '2027-02-19',
 '#e67e22', 'Propuesta de empresa spin off'),

('Permisos y autorizaciones necesarios',
 '2027-02-15', '2027-02-23',
 '#e67e22', 'Propuesta de empresa spin off'),

('Actividades que implican riesgos',
 '2027-02-18', '2027-02-26',
 '#e67e22', 'Propuesta de empresa spin off'),

('Prevención de riesgos laborales (PRL)',
 '2027-02-22', '2027-03-03',
 '#e67e22', 'Propuesta de empresa spin off'),

('Recursos materiales y humanos de cada actividad',
 '2027-02-25', '2027-03-05',
 '#e67e22', 'Propuesta de empresa spin off'),

('Posibles imprevistos',
 '2027-03-02', '2027-03-10',
 '#e67e22', 'Propuesta de empresa spin off'),

('Documentación necesaria',
 '2027-03-05', '2027-03-12',
 '#e67e22', 'Propuesta de empresa spin off'),


-- 4. RELACIÓN DE UNIDAD DE EMPRESA

('Procedimiento de seguimiento de las actividades',
 '2027-03-15', '2027-03-24',
 '#9b59b6', 'Relación de unidad de empresa'),

('Verificación de la calidad de los resultados de las actividades',
 '2027-03-22', '2027-04-02',
 '#9b59b6', 'Relación de unidad de empresa'),

('Identificación de posibles desviaciones en planificación',
 '2027-03-29', '2027-04-07',
 '#9b59b6', 'Relación de unidad de empresa'),

('Información de posibles desviaciones',
 '2027-04-05', '2027-04-09',
 '#9b59b6', 'Relación de unidad de empresa'),

('Solución y documentación de las desviaciones',
 '2027-04-08', '2027-04-16',
 '#9b59b6', 'Relación de unidad de empresa'),

('Definición y elaboración de documentación',
 '2027-04-12', '2027-04-23',
 '#9b59b6', 'Relación de unidad de empresa'),


-- 5. TRANSMISIÓN DE INFORMACIÓN

('Actitud ordenada y metódica',
 '2026-09-10', '2027-04-30',
 '#e74c3c', 'Transmisión de información'),

('Transmisión de información horizontal y vertical',
 '2026-11-16', '2027-04-30',
 '#e74c3c', 'Transmisión de información'),

('Uso de medios informáticos para transmitir información',
 '2026-09-10', '2027-04-30',
 '#e74c3c', 'Transmisión de información'),

('Términos técnicos en otros lenguajes estándares del sector',
 '2027-01-07', '2027-04-30',
 '#e74c3c', 'Transmisión de información');

COMMIT;