<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class Initial extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('auditoria', ['id' => false, 'primary_key' => ['id_auditoria']])
            ->addColumn('id_auditoria', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idusuario', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('accion', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('tabla_afectada', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('registro_id', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('datos_anteriores', 'json', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('datos_nuevos', 'json', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('ip_cliente', 'string', [
                'default' => null,
                'limit' => 45,
                'null' => true,
            ])
            ->addColumn('fecha_hora', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->create();

        $this->table('cita', ['id' => false, 'primary_key' => ['id_cita']])
            ->addColumn('id_cita', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idmedico', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('fecha_cita', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hora_cita', 'time', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('tipo_consulta', 'string', [
                'default' => 'Primera Vez',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('estado', 'string', [
                'default' => 'Reservada',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('motivo_cancelacion', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->create();

        $this->table('detalle_factura', ['id' => false, 'primary_key' => ['id_detalle_fact']])
            ->addColumn('id_detalle_fact', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idfactura', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('concepto', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('cantidad', 'integer', [
                'default' => '1',
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('precio_unitario', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('subtotal_linea', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->create();

        $this->table('detalle_receta', ['id' => false, 'primary_key' => ['id_detalle']])
            ->addColumn('id_detalle', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idreceta', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idmedicamento', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dosis', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('frecuencia', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('duracion_dias', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->create();

        $this->table('especialidades', ['id' => false, 'primary_key' => ['id_especialidad']])
            ->addColumn('id_especialidad', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre_especialidad', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addIndex(
                $this->index('nombre_especialidad')
                    ->setName('uk_especialidades_nombre')
                    ->setType('unique')
            )
            ->create();

        $this->table('factura', ['id' => false, 'primary_key' => ['id_factura']])
            ->addColumn('id_factura', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idcita', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('numero_factura', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('tipo_comprobante', 'string', [
                'default' => 'Boleta',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('subtotal', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('igv', 'decimal', [
                'default' => '0',
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('total', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('fecha_emision', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('estado_sunat', 'string', [
                'default' => 'Emitida',
                'limit' => 20,
                'null' => false,
            ])
            ->addIndex(
                $this->index('numero_factura')
                    ->setName('factura_numero_factura_key')
                    ->setType('unique')
            )
            ->create();

        $this->table('fichas_atencion', ['id' => false, 'primary_key' => ['id_ficha']])
            ->addColumn('id_ficha', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idhistoria', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idmedico', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idcita', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('idtriaje', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('fecha_hora', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('subjetivo', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('objetivo', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('diagnostico_cie10', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('plan_trabajo', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('historia_clinica', ['id' => false, 'primary_key' => ['id_historia']])
            ->addColumn('id_historia', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('codigo_historia', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('fecha_apertura', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addIndex(
                $this->index('dni')
                    ->setName('uk_historia_dni')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('codigo_historia')
                    ->setName('uk_historia_codigo')
                    ->setType('unique')
            )
            ->create();

        $this->table('horario_medico', ['id' => false, 'primary_key' => ['id_horario']])
            ->addColumn('id_horario', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idmedico', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dia_semana', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hora_inicio', 'time', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hora_fin', 'time', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('llaves_acceso', ['id' => false, 'primary_key' => ['id_llave']])
            ->addColumn('id_llave', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('llave', 'string', [
                'default' => null,
                'limit' => 64,
                'null' => false,
            ])
            ->addColumn('idrol', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('usada', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('creada_en', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('usada_en', 'timestampfractional', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addIndex(
                $this->index('llave')
                    ->setName('uk_llaves_acceso_llave')
                    ->setType('unique')
            )
            ->create();

        $this->table('medicamento', ['id' => false, 'primary_key' => ['id_medicamento']])
            ->addColumn('id_medicamento', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre_comercial', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('principio_activo', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('presentacion', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('stock', 'integer', [
                'default' => '0',
                'limit' => 10,
                'null' => false,
            ])
            ->create();

        $this->table('medico', ['id' => false, 'primary_key' => ['id_medico']])
            ->addColumn('id_medico', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idusuario', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('idespecialidad', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('a_paterno', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('a_materno', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('cmp', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('telefono', 'string', [
                'default' => null,
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => true,
            ])
            ->addColumn('fecha_contratacion', 'date', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('estado', 'string', [
                'default' => 'Activo',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('creado_en', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addIndex(
                $this->index('cmp')
                    ->setName('uk_medico_cmp')
                    ->setType('unique')
            )
            ->create();

        $this->table('notificacion', ['id' => false, 'primary_key' => ['id_notificacion']])
            ->addColumn('id_notificacion', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idusuario_destino', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('titulo', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('mensaje', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('leida', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('url_destino', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('creada_en', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->create();

        $this->table('orden_examen', ['id' => false, 'primary_key' => ['id_orden']])
            ->addColumn('id_orden', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idficha', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idmedico', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('fecha_solicitud', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('estado', 'string', [
                'default' => 'Pendiente',
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('paciente', ['id' => false, 'primary_key' => ['dni']])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idusuario', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('nombre', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('a_paterno', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('a_materno', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('fecha_nacimiento', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('genero', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('telefono', 'string', [
                'default' => null,
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('direccion', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('grupo_sanguineo', 'string', [
                'default' => null,
                'limit' => 5,
                'null' => true,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => true,
            ])
            ->addColumn('contacto_emergencia', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => true,
            ])
            ->addColumn('telefono_emergencia', 'string', [
                'default' => null,
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('observaciones_generales', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('fecha_registro', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('actualizado_en', 'timestampfractional', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('activo', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('pagos', ['id' => false, 'primary_key' => ['id_pago']])
            ->addColumn('id_pago', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idcita', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('monto_total', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('metodo_pago', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('estado_pago', 'string', [
                'default' => 'Pendiente',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('codigo_transaccion', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('fecha_pago', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('idfactura', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->create();

        $this->table('receta_medica', ['id' => false, 'primary_key' => ['id_receta']])
            ->addColumn('id_receta', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idficha', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idmedico', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('fecha_emision', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('indicaciones_generales', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('resultado_laboratorio', ['id' => false, 'primary_key' => ['id_resultado']])
            ->addColumn('id_resultado', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idorden', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idtipo_examen', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('valores_resultado', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('archivo_pdf_path', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('fecha_entrega', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->create();

        $this->table('roles', ['id' => false, 'primary_key' => ['id_rol']])
            ->addColumn('id_rol', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre_rol', 'string', [
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->addIndex(
                $this->index('nombre_rol')
                    ->setName('uk_roles_nombre')
                    ->setType('unique')
            )
            ->create();

        $this->table('servicio', ['id' => false, 'primary_key' => ['id_servicio']])
            ->addColumn('id_servicio', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre_servicio', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('precio_base', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('tipo', 'string', [
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->create();

        $this->table('tipo_examen', ['id' => false, 'primary_key' => ['id_tipo_examen']])
            ->addColumn('id_tipo_examen', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('nombre_examen', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('categoria', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('triaje', ['id' => false, 'primary_key' => ['id_triaje']])
            ->addColumn('id_triaje', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'default' => null,
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('fecha_llegada', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('peso', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 5,
                'scale' => 2,
            ])
            ->addColumn('altura', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 3,
                'scale' => 2,
            ])
            ->addColumn('frecuencia_cardiaca', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('frecuencia_respiratoria', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('temperatura', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 4,
                'scale' => 2,
            ])
            ->addColumn('observaciones', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('usuarios', ['id' => false, 'primary_key' => ['id_usuario']])
            ->addColumn('id_usuario', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('usuario', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('idrol', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('llave_unica', 'string', [
                'default' => null,
                'limit' => 64,
                'null' => true,
            ])
            ->addColumn('activo', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('creado_en', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('ultimo_acceso', 'timestampfractional', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addColumn('intentos_fallidos', 'integer', [
                'default' => '0',
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('bloqueado_hasta', 'timestampfractional', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'precision' => 6,
                'scale' => 6,
            ])
            ->addIndex(
                $this->index('usuario')
                    ->setName('uk_usuarios_usuario')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('email')
                    ->setName('uk_usuarios_email')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('llave_unica')
                    ->setName('uk_usuarios_llave')
                    ->setType('unique')
            )
            ->create();

        $this->table('auditoria')
            ->addForeignKey(
                $this->foreignKey('idusuario')
                    ->setReferencedTable('usuarios')
                    ->setReferencedColumns('id_usuario')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_auditoria_usuario')
            )
            ->update();

        $this->table('cita')
            ->addForeignKey(
                $this->foreignKey('idmedico')
                    ->setReferencedTable('medico')
                    ->setReferencedColumns('id_medico')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_cita_medico')
            )
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_cita_paciente')
            )
            ->update();

        $this->table('detalle_factura')
            ->addForeignKey(
                $this->foreignKey('idfactura')
                    ->setReferencedTable('factura')
                    ->setReferencedColumns('id_factura')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_detfact_factura')
            )
            ->update();

        $this->table('detalle_receta')
            ->addForeignKey(
                $this->foreignKey('idmedicamento')
                    ->setReferencedTable('medicamento')
                    ->setReferencedColumns('id_medicamento')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_detalle_medicamento')
            )
            ->addForeignKey(
                $this->foreignKey('idreceta')
                    ->setReferencedTable('receta_medica')
                    ->setReferencedColumns('id_receta')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_detalle_receta')
            )
            ->update();

        $this->table('factura')
            ->addForeignKey(
                $this->foreignKey('idcita')
                    ->setReferencedTable('cita')
                    ->setReferencedColumns('id_cita')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_factura_cita')
            )
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_factura_paciente')
            )
            ->update();

        $this->table('fichas_atencion')
            ->addForeignKey(
                $this->foreignKey('idcita')
                    ->setReferencedTable('cita')
                    ->setReferencedColumns('id_cita')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_ficha_cita')
            )
            ->addForeignKey(
                $this->foreignKey('idhistoria')
                    ->setReferencedTable('historia_clinica')
                    ->setReferencedColumns('id_historia')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_ficha_historia')
            )
            ->addForeignKey(
                $this->foreignKey('idmedico')
                    ->setReferencedTable('medico')
                    ->setReferencedColumns('id_medico')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_ficha_medico')
            )
            ->addForeignKey(
                $this->foreignKey('idtriaje')
                    ->setReferencedTable('triaje')
                    ->setReferencedColumns('id_triaje')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_ficha_triaje')
            )
            ->update();

        $this->table('historia_clinica')
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_historia_paciente')
            )
            ->update();

        $this->table('horario_medico')
            ->addForeignKey(
                $this->foreignKey('idmedico')
                    ->setReferencedTable('medico')
                    ->setReferencedColumns('id_medico')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_horario_medico')
            )
            ->update();

        $this->table('llaves_acceso')
            ->addForeignKey(
                $this->foreignKey('idrol')
                    ->setReferencedTable('roles')
                    ->setReferencedColumns('id_rol')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_llaves_acceso_roles')
            )
            ->update();

        $this->table('medico')
            ->addForeignKey(
                $this->foreignKey('idespecialidad')
                    ->setReferencedTable('especialidades')
                    ->setReferencedColumns('id_especialidad')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_medico_especialidad')
            )
            ->addForeignKey(
                $this->foreignKey('idusuario')
                    ->setReferencedTable('usuarios')
                    ->setReferencedColumns('id_usuario')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_medico_usuario')
            )
            ->update();

        $this->table('notificacion')
            ->addForeignKey(
                $this->foreignKey('idusuario_destino')
                    ->setReferencedTable('usuarios')
                    ->setReferencedColumns('id_usuario')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_notificacion_usuario')
            )
            ->update();

        $this->table('orden_examen')
            ->addForeignKey(
                $this->foreignKey('idficha')
                    ->setReferencedTable('fichas_atencion')
                    ->setReferencedColumns('id_ficha')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_orden_ficha')
            )
            ->addForeignKey(
                $this->foreignKey('idmedico')
                    ->setReferencedTable('medico')
                    ->setReferencedColumns('id_medico')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_orden_medico')
            )
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_orden_paciente')
            )
            ->update();

        $this->table('paciente')
            ->addForeignKey(
                $this->foreignKey('idusuario')
                    ->setReferencedTable('usuarios')
                    ->setReferencedColumns('id_usuario')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_paciente_usuario')
            )
            ->update();

        $this->table('pagos')
            ->addForeignKey(
                $this->foreignKey('idcita')
                    ->setReferencedTable('cita')
                    ->setReferencedColumns('id_cita')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_pagos_cita')
            )
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_pagos_paciente')
            )
            ->addForeignKey(
                $this->foreignKey('idfactura')
                    ->setReferencedTable('factura')
                    ->setReferencedColumns('id_factura')
                    ->setDelete('SET_NULL')
                    ->setUpdate('NO_ACTION')
                    ->setName('pagos_idfactura_fkey')
            )
            ->update();

        $this->table('receta_medica')
            ->addForeignKey(
                $this->foreignKey('idficha')
                    ->setReferencedTable('fichas_atencion')
                    ->setReferencedColumns('id_ficha')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_receta_ficha')
            )
            ->addForeignKey(
                $this->foreignKey('idmedico')
                    ->setReferencedTable('medico')
                    ->setReferencedColumns('id_medico')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_receta_medico')
            )
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_receta_paciente')
            )
            ->update();

        $this->table('resultado_laboratorio')
            ->addForeignKey(
                $this->foreignKey('idorden')
                    ->setReferencedTable('orden_examen')
                    ->setReferencedColumns('id_orden')
                    ->setDelete('CASCADE')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_resultado_orden')
            )
            ->addForeignKey(
                $this->foreignKey('idtipo_examen')
                    ->setReferencedTable('tipo_examen')
                    ->setReferencedColumns('id_tipo_examen')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_resultado_tipo_examen')
            )
            ->update();

        $this->table('triaje')
            ->addForeignKey(
                $this->foreignKey('dni')
                    ->setReferencedTable('paciente')
                    ->setReferencedColumns('dni')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_triaje_paciente')
            )
            ->update();

        $this->table('usuarios')
            ->addForeignKey(
                $this->foreignKey('idrol')
                    ->setReferencedTable('roles')
                    ->setReferencedColumns('id_rol')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('fk_usuarios_roles')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('auditoria')
            ->dropForeignKey(
                'idusuario'
            )->save();

        $this->table('cita')
            ->dropForeignKey(
                'idmedico'
            )
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('detalle_factura')
            ->dropForeignKey(
                'idfactura'
            )->save();

        $this->table('detalle_receta')
            ->dropForeignKey(
                'idmedicamento'
            )
            ->dropForeignKey(
                'idreceta'
            )->save();

        $this->table('factura')
            ->dropForeignKey(
                'idcita'
            )
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('fichas_atencion')
            ->dropForeignKey(
                'idcita'
            )
            ->dropForeignKey(
                'idhistoria'
            )
            ->dropForeignKey(
                'idmedico'
            )
            ->dropForeignKey(
                'idtriaje'
            )->save();

        $this->table('historia_clinica')
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('horario_medico')
            ->dropForeignKey(
                'idmedico'
            )->save();

        $this->table('llaves_acceso')
            ->dropForeignKey(
                'idrol'
            )->save();

        $this->table('medico')
            ->dropForeignKey(
                'idespecialidad'
            )
            ->dropForeignKey(
                'idusuario'
            )->save();

        $this->table('notificacion')
            ->dropForeignKey(
                'idusuario_destino'
            )->save();

        $this->table('orden_examen')
            ->dropForeignKey(
                'idficha'
            )
            ->dropForeignKey(
                'idmedico'
            )
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('paciente')
            ->dropForeignKey(
                'idusuario'
            )->save();

        $this->table('pagos')
            ->dropForeignKey(
                'idcita'
            )
            ->dropForeignKey(
                'dni'
            )
            ->dropForeignKey(
                'idfactura'
            )->save();

        $this->table('receta_medica')
            ->dropForeignKey(
                'idficha'
            )
            ->dropForeignKey(
                'idmedico'
            )
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('resultado_laboratorio')
            ->dropForeignKey(
                'idorden'
            )
            ->dropForeignKey(
                'idtipo_examen'
            )->save();

        $this->table('triaje')
            ->dropForeignKey(
                'dni'
            )->save();

        $this->table('usuarios')
            ->dropForeignKey(
                'idrol'
            )->save();

        $this->table('auditoria')->drop()->save();
        $this->table('cita')->drop()->save();
        $this->table('detalle_factura')->drop()->save();
        $this->table('detalle_receta')->drop()->save();
        $this->table('especialidades')->drop()->save();
        $this->table('factura')->drop()->save();
        $this->table('fichas_atencion')->drop()->save();
        $this->table('historia_clinica')->drop()->save();
        $this->table('horario_medico')->drop()->save();
        $this->table('llaves_acceso')->drop()->save();
        $this->table('medicamento')->drop()->save();
        $this->table('medico')->drop()->save();
        $this->table('notificacion')->drop()->save();
        $this->table('orden_examen')->drop()->save();
        $this->table('paciente')->drop()->save();
        $this->table('pagos')->drop()->save();
        $this->table('receta_medica')->drop()->save();
        $this->table('resultado_laboratorio')->drop()->save();
        $this->table('roles')->drop()->save();
        $this->table('servicio')->drop()->save();
        $this->table('tipo_examen')->drop()->save();
        $this->table('triaje')->drop()->save();
        $this->table('usuarios')->drop()->save();
    }
}
