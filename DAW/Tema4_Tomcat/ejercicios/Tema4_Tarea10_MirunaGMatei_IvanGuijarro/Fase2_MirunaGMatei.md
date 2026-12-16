
# Alternativas a Apache Tomcat en Ubuntu

| | |
| :--- | :--- |
| **Autores** | Miruna Georgiana Matei (Miuu) Iván Guijarro |
| **Sistema operativo** | Ubuntu 24.04 LTS |
| **Servicios analizados** | Apache Tomcat 10.1 (paquete `tomcat10`) y Eclipse Jetty 12 |

---

## 2. Instalación y despliegue en Ubuntu (Eclipse Jetty)

### 2.1. Requisitos y planificación

Jetty 12 necesita Java 17 o superior (Ubuntu 24.04 incluye Java 21). Se usa el entorno **ee10** (Jakarta EE 10, Servlet 6.0), el mismo nivel que el Tomcat 10.1 instalado, de modo que el mismo WAR funciona en ambos.

La instalación separa la distribución de la configuración:

| Variable | Ruta | Contenido | Quién puede escribir |
| :--- | :--- | :--- | :--- |
| `JETTY_HOME` | `/opt/jetty` | Distribución de Jetty (librerías, módulos, `start.jar`), solo lectura | `root` |
| `JETTY_BASE` | `/var/lib/jetty` | Configuración de la instancia, aplicaciones y registros | `jetty` |

Tomcat y Jetty usan el puerto 8080 por defecto, por lo que se detiene Tomcat mientras se trabaja con Jetty:

```bash
java -version
sudo systemctl stop tomcat10
```

### 2.2. Usuario de sistema sin privilegios

```bash
sudo useradd --system --user-group --no-create-home --shell /usr/sbin/nologin jetty
id jetty
```

![Terminal con `java -version` y `id jetty`](./imgs/captura1.jpg)

### 2.3. Descarga de la distribución (`JETTY_HOME`)

Se obtiene la última versión estable de la rama 12.0 desde Maven Central y se descomprime en `/opt`, con un enlace simbólico `/opt/jetty`:

```bash
JETTY_VERSION=$(curl -s https://repo1.maven.org/maven2/org/eclipse/jetty/jetty-home/maven-metadata.xml \
  | grep -oE "<version>12\.0\.[0-9]+</version>" | sed -E 's/<[^>]+>//g' | sort -V | tail -1)
echo "Versión: $JETTY_VERSION"

cd /tmp
wget https://repo1.maven.org/maven2/org/eclipse/jetty/jetty-home/$JETTY_VERSION/jetty-home-$JETTY_VERSION.tar.gz
sudo tar -xzf jetty-home-$JETTY_VERSION.tar.gz -C /opt/
sudo ln -sfn /opt/jetty-home-$JETTY_VERSION /opt/jetty
ls -l /opt/
```

![Terminal con la versión elegida y `ls -l /opt/` mostrando el enlace `jetty`](./imgs/captura2.jpg)


### 2.4. Creación de la instancia (`JETTY_BASE`) y módulos

```bash
sudo mkdir -p /var/lib/jetty
sudo chown jetty:jetty /var/lib/jetty
cd /var/lib/jetty

sudo -u jetty java -jar /opt/jetty/start.jar \
  --add-modules=server,http,ee10-deploy,ee10-jsp,console-capture,requestlog
```

Si Jetty pregunta si descarga algún archivo, se responde `y`.

| Módulo | Función |
| :--- | :--- |
| `server` | Servidor base y *pool* de hilos |
| `http` | Conector HTTP (puerto 8080 por defecto) |
| `ee10-deploy` | Despliegue automático de WAR desde `webapps/` (entorno ee10) |
| `ee10-jsp` | Compilación de JSP (basada en Jasper) |
| `console-capture` | Guarda la salida del servidor en ficheros de `logs/` |
| `requestlog` | Registro de accesos en `logs/` |

```bash
ls -l /var/lib/jetty
ls /var/lib/jetty/start.d
```

![Salida de `--add-modules` y contenido de `/var/lib/jetty` (`start.d`, `webapps`, `logs`...)](./imgs/captura3.jpg)

### 2.5. Arranque en primer plano y despliegue del WAR

Antes de arrancar, se comprueba que existe la carpeta de aplicaciones y que el puerto 8080 está libre:

```bash
ls -ld /var/lib/jetty/webapps
sudo ss -tlnp | grep 8080
```

En una terminal se arranca Jetty. Esta terminal queda ocupada mientras el servidor esté en marcha:

```bash
cd /var/lib/jetty
sudo -u jetty java -jar /opt/jetty/start.jar
```

Como el módulo `console-capture` redirige la salida a ficheros, en pantalla solo se muestra la ruta del registro (`/var/lib/jetty/logs/AAAA_MM_DD.jetty.log`). El registro se consulta en una segunda terminal:

```bash
ls /var/lib/jetty/logs
sudo tail -n 30 /var/lib/jetty/logs/*.jetty.log
```

En esa misma segunda terminal se copia el WAR de las prácticas anteriores. Jetty lo detecta y lo despliega en caliente, con la ruta `/hola` tomada del nombre del archivo:

```bash
sudo cp ~/hola.war /var/lib/jetty/webapps/
sudo chown jetty:jetty /var/lib/jetty/webapps/hola.war
sleep 5
sudo grep -E "Started|hola" /var/lib/jetty/logs/*.jetty.log
```

En el registro aparecen las líneas de arranque del servidor (`Started ...`) y de despliegue de la aplicación `/hola`.

![Registro de Jetty con el despliegue de `/hola` y el arranque del servidor](./imgs/captura4.jpg)

### 2.6. Verificación

```bash
curl -I http://localhost:8080/hola/
```

Y desde el navegador: `http://localhost:8080/hola/`.

![Navegador (o `curl`) con la aplicación `/hola` respondiendo desde Jetty](./imgs/captura5.jpg)

**Evidencia de que responde Jetty:** la página `hola` contiene un texto fijo que menciona Tomcat, así que se crea una segunda aplicación mínima que muestra el servidor que la ejecuta. Sirve igual para Tomcat y para Jetty:

```bash
mkdir -p ~/info/WEB-INF && cd ~/info
cat > index.jsp <<'EOF'
<%@ page contentType="text/html; charset=UTF-8" %>
<h1>Servidor: <%= application.getServerInfo() %></h1>
<p>Servlet API: <%= application.getMajorVersion() %>.<%= application.getMinorVersion() %></p>
<p>Java: <%= System.getProperty("java.version") %></p>
EOF
jar -cvf ../info.war *

sudo cp ~/info.war /var/lib/jetty/webapps/
sudo chown jetty:jetty /var/lib/jetty/webapps/info.war
sleep 3
curl http://localhost:8080/info/
```

![Respuesta de `/info/` mostrando `jetty/...` como servidor](./imgs/captura6.jpg)

Se detiene Jetty con `Ctrl+C` en la primera terminal.

### 2.7. Ejecución como servicio (systemd)

```bash
sudo tee /etc/systemd/system/jetty.service > /dev/null <<'EOF'
[Unit]
Description=Eclipse Jetty
After=network.target

[Service]
Type=simple
User=jetty
Group=jetty
WorkingDirectory=/var/lib/jetty
ExecStart=/usr/bin/java -Djetty.base=/var/lib/jetty -jar /opt/jetty/start.jar
Restart=on-failure
SuccessExitStatus=143

[Install]
WantedBy=multi-user.target
EOF

sudo systemctl daemon-reload
sudo systemctl enable --now jetty
systemctl status jetty --no-pager
ls /var/lib/jetty/logs
```

![`systemctl status jetty` activo y listado de `/var/lib/jetty/logs`](./imgs/captura7.jpg)