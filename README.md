# WooCommerceCFDI33_3.x

Woocommerce es una herramienta muy sencilla e intuitiva que
permite montar una tienda en línea con una amplia variedad de
funcionalidades que junto con otros plugins complementan las
operaciones básicas de ecommerce.

El plugin de Factura.com proporciona integración con la platafor-
ma de Factura.com incluyendo las siguientes funciones:

- Reporte de Facturas enviadas y canceladas en el panel de administración.
- Enviar facturas por email a los clientes automáticamente y cancelar facturas
desde el panel de administración.
- Funcionalidad para que los clientes creen facturas directamente desde el área
de clientes.
Reportes de historial de facturas y pedidos pendientes de facturar.

## Fix 16/12/2026

- Con la forma de pago `05 - Monedero Electrónico` ya se puede generar la factura. Antes el formulario pedía los últimos 4 dígitos de la cuenta o tarjeta, pero el campo está oculto para esa forma de pago, así que no se podía continuar.

## Fix 14/12/2026

- El shortcode `[facturacom_form]` ahora devuelve el HTML en lugar de imprimirlo. Antes el formulario se pintaba fuera de lugar: en temas de bloques aparecía encima del menú y del título de la página, y en temas clásicos encima del texto que precede al shortcode.

## Feature 07/12/2026

- Se protegen las acciones administrativas (guardar configuración, cancelar, enviar y descargar facturas): ahora requieren el permiso `manage_woocommerce` y un nonce válido.
- La configuración (llaves de API) se guarda en la base de datos de WordPress en lugar de `inc/facturacom.conf`. Al actualizar se migra automáticamente y se elimina el archivo anterior junto con los logs de `inc/logs/`.
  - **Importante al actualizar desde una versión anterior:** la migración solo funciona si `inc/facturacom.conf` sigue en la carpeta del plugin (actualizar por FTP copiando los archivos encima). Si se actualiza subiendo el ZIP en WordPress, la carpeta se reemplaza y la configuración se pierde, igual que en versiones anteriores; en ese caso hay que volver a capturar las llaves y los ajustes en el panel del plugin.
- Los logs ya no incluyen las llaves de API y se guardan en `wp-content/uploads/facturacom-logs/` con acceso web bloqueado.
- Al cancelar desde el historial se cancela la factura de la fila seleccionada (antes se tomaba siempre la primera de la tabla) y la página se recarga para mostrar el nuevo estado.
- Autofacturación de ventas sin email (por ejemplo, ventas de mostrador de OpenPOS): si el pedido no tiene email registrado, el formulario valida con el total del ticket. Antes un pedido sin email se podía facturar dejando el email vacío. El filtro `facturacom_order_id` permite traducir el número impreso en el ticket al ID del pedido.
- El plazo de facturación compara año y mes: se permite facturar en el mes del pedido y en el siguiente hasta el día configurado. Antes solo se comparaba el mes, así que se podían facturar pedidos de años anteriores del mismo mes, y desde enero los de diciembre del año anterior.

## Feature 19/06/2026

- Se añade validación de RFC al consultar orden timbrada.

## Feature 28/03/2025

- Se hace responsive la tabla Detalle de Pedido.

## Feature 24/09/2024

- Se corrige redondeo de campo Descuento.

## Feature 15/08/2024

- Ahora el plugin acepta comillas dobles en el campo razon social, nombre y apellido.

## Feature 13/08/2024

- Ahora se muestra el descuento en el paso 3 del plugin, en el pdf y xml.

## Feature 04/07/2024

- Ahora ya no se toman en cuenta los conceptos y conceptos de envio con precio total de $0 durante el proceso de timbrado.

## Feature 08/03/2024

- Ahora se toma en cuenta la clave SKU que tienen asignado los productos para el timbrado. También se agrega el producto de tipo 'variable' como válido para el timbrado.

## Feature 24/08/2023

- Se corrige el problema que ocasionaba que se duplicaran registros en el catalogo de clientes al timbrar un CFDI a través del plugin

## Feature 05/11/2022

- Ahora se toman en cuenta los decimales configurados en woocommerce para el cálculo de los conceptos.

## Feature 06/04/2022

- Se sustituye la versión de timbrado de cfdi 3.3 por 4.0, por lo que los campos necesarios se modifican.

## Feature 24/01/2022

- Se agrego F_IVA para permitir el IVA individual por producto

## Feature 14/01/2022

- Se agregó el nuevo modo de cancelación para la reforma físcal 2022

## Fix 14/01/2022

- Se corrigió el bug que no permitía descargar, cancelar o enviar correo en la lista de facturas a apartir de la segunda pagina de la tabla.

## Feature 08/06/2021

- Se agregó el método de pago "Intermediario de pagos"

## Fix 27/05/21

- Validación cuando el pedido no existe

## Fix 20/04/21

- Calculo correcto del IVA

## Fix 14/06/20

- Nueva Opción de elegir USO CFDI en tienda antes de realizar factura
- Solución de error al tratar con cantidades decimales de producto (a granel)

## Fix 18/05/20

- Descarga de documentos
- Modo Api: Sandbox & Production
- Mejoras de mensajes de error
- Cambios endpoints
