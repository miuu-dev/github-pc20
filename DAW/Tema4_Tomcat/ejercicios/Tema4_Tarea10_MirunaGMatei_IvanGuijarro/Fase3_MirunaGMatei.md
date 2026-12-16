
# Alternativas a Apache Tomcat en Ubuntu

| | |
| :--- | :--- |
| **Autores** | Miruna Georgiana Matei (Miuu) Iván Guijarro |
| **Sistema operativo** | Ubuntu 24.04 LTS |
| **Servicios analizados** | Apache Tomcat 10.1 (paquete `tomcat10`) y Eclipse Jetty 12 |

---


## 3. Equivalencias arquitectónicas y de configuración

### 3.1. Mapeo de conceptos Tomcat → Jetty

| Tomcat | Jetty | Notas |
| :--- | :--- | :--- |
| `conf/server.xml` (conectores, puertos, hilos) | `start.d/*.ini` en `JETTY_BASE` (por ejemplo `http.ini`, `server.ini`) | Los módulos (`modules/*.mod`) cargan los XML de `JETTY_HOME/etc` (por ejemplo `jetty-http.xml`), y sus parámetros se ajustan con propiedades en los `.ini`, sin editar el XML. |
| `<Connector port="8080">` | `jetty.http.port` | Módulo `http`. |
| `maxThreads` / `minSpareThreads` | `jetty.threadPool.maxThreads` / `jetty.threadPool.minThreads` | Se ajustan en el `.ini` del servidor. |
| `connectionTimeout` | `jetty.http.idleTimeout` | Tiempo de inactividad del conector. |
| `conf/web.xml` (valores por defecto) | `JETTY_HOME/etc/webdefault-ee10.xml` | Descriptor por defecto: servlet por defecto, servlet JSP, tipos MIME y archivos de bienvenida. Cada aplicación lo amplía con su `WEB-INF/web.xml`. |
| `conf/context.xml` | Descriptor de contexto `webapps/<app>.xml` (`WebAppContext`) y `WEB-INF/jetty-web.xml` | No hay un archivo global único: el contexto se define por aplicación, y los valores comunes de despliegue están en el módulo `ee10-deploy`. |
| `webapps/` | `JETTY_BASE/webapps/` | La ruta de contexto se toma del nombre del archivo, y `ROOT.war` se publica en `/`. Despliegue en caliente. |
| `logs/` (`catalina.out`) | `JETTY_BASE/logs/*.stderrout.log` | Módulo `console-capture`. |
| `logs/` (`localhost_access_log`) | `JETTY_BASE/logs/*.request.log` | Módulo `requestlog`. |
| `bin/` y `systemctl tomcat10` | `start.jar` (`--list-modules`, `--list-config`) y `systemctl jetty` | Jetty se arranca con `java -jar start.jar`. |
| Jasper (JSP) | Módulo `ee10-jsp` (basado en Jasper) | Ambos compilan los JSP a servlets. |
| Coyote + Catalina | Conector (`ServerConnector`) + cadena de manejadores + `WebAppContext` | Jetty es modular: solo se cargan los módulos habilitados. |

Se puede ver la configuración efectiva y los módulos activos con:

```bash
cd /var/lib/jetty
sudo -u jetty java -jar /opt/jetty/start.jar --list-modules=-all | head -30
sudo -u jetty java -jar /opt/jetty/start.jar --list-config | head -50
```

![Salida de `--list-modules` o `--list-config`](./imgs/captura8.jpg)

### 3.2. Cambio práctico: puerto HTTP de 8080 a 8085

```bash
sudo cat /var/lib/jetty/start.d/http.ini | grep -n "jetty.http.port"
sudo nano /var/lib/jetty/start.d/http.ini
```

Se descomenta o se añade la línea:

```
jetty.http.port=8080
```

```bash
sudo systemctl restart jetty
sleep 5
sudo ss -tlnp | grep java
curl -I http://localhost:8085/hola/
curl -I http://localhost:8080/hola/    # ya no responde
```

![`http.ini` con el puerto 8085 y la salida de `ss` y `curl` con `200` en el puerto 8085 y sin respuesta en el 8080](./imgs/captura9.jpg)

### 3.3. Medición de arranque y consumo de memoria

Se comparan Tomcat y Jetty con la misma aplicación (`hola`) y con un solo servidor activo cada vez. Se definen dos funciones auxiliares en la terminal:

```bash
# Tiempo hasta que el servidor acepta conexiones (sin hacer ninguna petición HTTP)
arranque() {   # uso: arranque <servicio> <puerto>
  sudo systemctl stop "$1"; sleep 2
  local ini fin
  ini=$(date +%s.%N)
  sudo systemctl start "$1"
  until (echo > /dev/tcp/127.0.0.1/"$2") 2>/dev/null; do sleep 0.05; done
  fin=$(date +%s.%N)
  echo "$ini $fin" | awk -v s="$1" '{printf "%s: %.2f s hasta aceptar conexiones\n", s, $2-$1}'
}

# Memoria residente (RSS) del proceso Java de un usuario
rss() {        # uso: rss <usuario>
  local pid
  pid=$(pgrep -u "$1" -x java | head -1)
  ps -o rss= -p "$pid" | awk -v u="$1" '{printf "%s: RSS = %.1f MB\n", u, $1/1024}'
}
```

Procedimiento:

```bash
# --- Tomcat (puerto 8080) ---
sudo systemctl stop jetty
arranque tomcat10 8080
sleep 10; rss tomcat                                  # en reposo
curl -s -o /dev/null http://localhost:8080/hola/
sleep 2;  rss tomcat                                  # tras una petición

# --- Jetty (puerto 8085) ---
sudo systemctl stop tomcat10
arranque jetty 8085
sleep 10; rss jetty                                   # en reposo
curl -s -o /dev/null http://localhost:8085/hola/
sleep 2;  rss jetty                                   # tras una petición
```

El consumo se mide también con `top` o `ps` (columna RSS, en KB). Se repite el procedimiento 3 veces y se anotan los valores.

![Terminal con las salidas de `arranque` y `rss` de Jetty y Tomcat](./imgs/captura10.jpg)

**Resultados:**

| Medida | Tomcat 10.1 | Jetty 12 | Diferencia (Jetty respecto a Tomcat) |
| :--- | :--- | :--- | :--- |
| Arranque hasta aceptar conexiones (s) | 2,25 | 3,07 | +0,82 s (+36 %) |
| RSS en reposo (MB) | 159,2 | 111,0 | −48,2 MB (−30 %) |
| RSS tras una petición (MB) | 160,4 | 135,1 | −25,3 MB (−16 %) |
| Aplicaciones cargadas | `hola`, ROOT, Manager y Host Manager| `hola`, `info`| |

**Análisis:**

- **Arranque:** Tomcat arrancó más rápido que Jetty: 2,25 s frente a 3,07 s, unos 0,8 s de diferencia. Jetty tiene que cargar sus módulos, preparar el directorio temporal y desempaquetar las aplicaciones antes de abrir el puerto.
- **Memoria en reposo:** Jetty consumió 111,0 MB frente a 159,2 MB de Tomcat, un 30 % menos, a pesar de que Tomcat tiene cargadas más aplicaciones (Manager y Host Manager).
- **Memoria tras una petición:** Tomcat apenas varió (de 159,2 a 160,4 MB, +1,2 MB), mientras que Jetty subió de 111,0 a 135,1 MB (+24,1 MB). Una posible explicación es que Jetty inicializa y compila el JSP en la primera petición después de arrancar, mientras que Tomcat conserva en su directorio de trabajo los JSP ya compilados. Con esta prueba no se puede confirmar. Aun así, Jetty sigue por debajo de Tomcat (135,1 MB frente a 160,4 MB).
- **Limitaciones:** cada valor es una única medición y ambos servidores usan la configuración de memoria por defecto de la JVM. Las aplicaciones cargadas no coinciden: Tomcat carga cuatro (`hola`, ROOT, Manager y Host Manager) y Jetty dos (`hola` e `info`), por lo que la comparación es aproximada. En la prueba solo se solicitó `hola`, de modo que el JSP de `info` no llegó a compilarse en Jetty. El tiempo de arranque mide hasta que el puerto acepta conexiones, no hasta que la aplicación ha respondido.
- **Conclusión:** Jetty, por ser modular y cargar solo lo que se le pide, tiene una huella de memoria menor en reposo y tras la primera petición. Eso lo hace interesante para entornos con poca memoria o contenedores pequeños. En esta prueba, sin embargo, no arrancó más rápido que Tomcat.

### 3.4. Restauración del entorno

```bash
sudo systemctl start tomcat10
```

Si se quiere conservar Jetty a la vez, se deja en el puerto 8085, y Tomcat en el 8080.