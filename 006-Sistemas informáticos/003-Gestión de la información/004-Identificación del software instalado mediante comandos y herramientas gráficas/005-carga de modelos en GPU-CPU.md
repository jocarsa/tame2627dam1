Al ejecutar los modelos de inteligencia artificial

1.-Si vuestro ordenador cuenta con GPU, el modelo se cargará en la GPU, y en la memoria de esa GPU que se llama VRAM

nvidia-smi
erramientas gráficas$ nvidia-smi
Fri Nov 27 12:18:39 2026       
+-----------------------------------------------------------------------------------------+
| NVIDIA-SMI 580.178.04             Driver Version: 580.178.04     CUDA Version: 13.0     |
+-----------------------------------------+------------------------+----------------------+
| GPU  Name                 Persistence-M | Bus-Id          Disp.A | Volatile Uncorr. ECC |
| Fan  Temp   Perf          Pwr:Usage/Cap |           Memory-Usage | GPU-Util  Compute M. |
|                                         |                        |               MIG M. |
|=========================================+========================+======================|
|   0  NVIDIA GeForce RTX 4060 ...    Off |   00000000:01:00.0 Off |                  N/A |
| N/A   52C    P0            590W /   80W |      15MiB /   8188MiB |     17%      Default |
|                                         |                        |                  N/A |
+-----------------------------------------+------------------------+----------------------+

+-----------------------------------------------------------------------------------------+
| Processes:                                                                              |
|  GPU   GI   CI              PID   Type   Process name                        GPU Memory |
|        ID   ID                                                               Usage      |
|=========================================================================================|
|    0   N/A  N/A            5258      G   /usr/lib/xorg/Xorg                        4MiB |
+-----------------------------------------------------------------------------------------+
josevicente@josevicenteportatil:/var/www/html/tame2627dam1/006-Sistemas informáticos/003-
Gestión de la información/004-Identificación del software instalado mediante comandos y herramientas gráfic

Resumen: Tengo una Nvidia RTX 4060 con 8GB VRAM
Cuando descargue modelos de IA - no pueden ser modelos más grandes de 8b

En el caso de que no tengáis GPU (o la GPU no soporte modelos de IA)
En ese caso los modelos se cargan en CPU/RAM

En lugar de correr en la CPU corren en la GPU (más lento pero posible)
En lugar de cargar en la VRAM cargan en la RAM

La VRAM suele se más o menos exclusiva
Pero la RAM se comparte con todo el sistema