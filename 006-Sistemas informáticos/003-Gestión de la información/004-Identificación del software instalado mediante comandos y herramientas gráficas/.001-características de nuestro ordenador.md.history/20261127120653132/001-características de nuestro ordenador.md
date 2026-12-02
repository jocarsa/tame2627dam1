hostnamectl

josevicente@josevicenteportatil:/var/www/html/tame2627dam1/006-Sistemas informáticos/003-
Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráficas$ hostnamectl
 Static hostname: josevicenteportatil
       Icon name: computer-laptop
         Chassis: laptop 💻
      Machine ID: 91b7564ae4fb40609ac3bf7c4d0a9c48
         Boot ID: daa5e149ce5e4d88858e569a388e880f
Operating System: Ubuntu 24.04.3 LTS                  
          Kernel: Linux 6.14.0-37-generic
    Architecture: x86-64
 Hardware Vendor: ASUSTeK COMPUTER INC.
  Hardware Model: ASUS TUF Gaming F15 FX507VV_TUF507VV
Firmware Version: FX507VV.327
   Firmware Date: Thu 2024-02-29
    Firmware Age: 2y 8month 4w                        


Averiguar la CPU_
lscpu


Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráficas$ lscpu
Arquitectura:                            x86_64
  modo(s) de operación de las CPUs:      32-bit, 64-bit
  Address sizes:                         39 bits physical, 48 bits virtual
  Orden de los bytes:                    Little Endian
CPU(s):                                  16
  Lista de la(s) CPU(s) en línea:        0-15
ID de fabricante:                        GenuineIntel
  Nombre del modelo:                     13th Gen Intel(R) Core(TM) i7-13620H
    Familia de CPU:                      6
    Modelo:                              186
    Hilo(s) de procesamiento por núcleo: 2
    Núcleo(s) por «socket»:              10
    «Socket(s)»                          1
    Revisión:                            2
    CPU(s) scaling MHz:                  79%
    CPU MHz máx.:                        4900,0000
    CPU MHz mín.:                        400,0000
    BogoMIPS:                            5836,80
    Indicadores:                         fpu vme de pse tsc msr pae mce cx8 apic sep mtrr
                                          pge mca cmov pat pse36 clflush dts acpi mmx fxs
                                         r sse sse2 ss ht tm pbe syscall nx pdpe1gb rdtsc
                                         p lm constant_tsc art arch_perfmon pebs bts rep_
                                         good nopl xtopology nonstop_tsc cpuid aperfmperf
                                          tsc_known_freq pni pclmulqdq dtes64 monitor ds_
                                         cpl vmx smx est tm2 ssse3 sdbg fma cx16 xtpr pdc
                                         m pcid sse4_1 sse4_2 x2apic movbe popcnt tsc_dea
                                         dline_timer aes xsave avx f16c rdrand lahf_lm ab
                                         m 3dnowprefetch cpuid_fault epb ssbd ibrs ibpb s
                                         tibp ibrs_enhanced tpr_shadow flexpriority ept v
                                         pid ept_ad fsgsbase tsc_adjust bmi1 avx2 smep bm
                                         i2 erms invpcid rdseed adx smap clflushopt clwb 
                                         intel_pt sha_ni xsaveopt xsavec xgetbv1 xsaves s
                                         plit_lock_detect user_shstk avx_vnni dtherm ida 
                                         arat pln pts hwp hwp_notify hwp_act_window hwp_e
                                         pp hwp_pkg_req hfi vnmi umip pku ospke waitpkg g
                                         fni vaes vpclmulqdq rdpid movdiri movdir64b fsrm
                                          md_clear serialize arch_lbr ibt flush_l1d arch_
                                         capabilities
Virtualization features:                 
  Virtualización:                        VT-x
Caches (sum of all):                     
  L1d:                                   416 KiB (10 instances)
  L1i:                                   448 KiB (10 instances)
  L2:                                    9,5 MiB (7 instances)
  L3:                                    24 MiB (1 instance)
NUMA:                                    
  Modo(s) NUMA:                          1
  CPU(s) del nodo NUMA 0:                0-15
Vulnerabilities:                         
  Gather data sampling:                  Not affected
  Ghostwrite:                            Not affected
  Indirect target selection:             Not affected
  Itlb multihit:                         Not affected
  L1tf:                                  Not affected
  Mds:                                   Not affected
  Meltdown:                              Not affected
  Mmio stale data:                       Not affected
  Reg file data sampling:                Mitigation; Clear Register File
  Retbleed:                              Not affected
  Spec rstack overflow:                  Not affected
  Spec store bypass:                     Mitigation; Speculative Store Bypass disabled vi
                                         a prctl
  Spectre v1:                            Mitigation; usercopy/swapgs barriers and __user 
                                         pointer sanitization
  Spectre v2:                            Mitigation; Enhanced / Automatic IBRS; IBPB cond
                                         itional; PBRSB-eIBRS SW sequence; BHI BHI_DIS_S
  Srbds:                                 Not affected
  Tsa:                                   Not affected
  Tsx async abort:                       Not affected
  Vmscape:                               Mitigation; IBPB before exit to userspace
josevicente@josevicenteportatil:/var/www/html/tame2627dam1/006-Sistemas informáticos/003-
Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráficas$ ^C
josevicente@josevicenteportatil:/var/www/html/tame2627dam1/006-Sistemas informáticos/003-
Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráfica

Cuantos nucleos tenemos = 16
Cual es la velocidad máxima del procesador = 4900MHz = 4.9GHz

Averiguar la RAM:
free -h
josevicente@josevicenteportatil:/var/www/html/tame2627dam1/006-Sistemas informáticos/003-
Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráficas$ free -h
               total       usado       libre  compartido   búf/caché  disponible
Mem:            15Gi       5,9Gi       1,0Gi       997Mi         9Gi       9,4Gi
Inter:         4,0Gi       549Mi 