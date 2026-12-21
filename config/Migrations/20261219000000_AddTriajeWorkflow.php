<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddTriajeWorkflow extends BaseMigration
{
    /**
     * Apply the triaje workflow fields.
     */
    public function up(): void
    {
        $this->table('triaje_mensajes')
            ->addColumn('tipo', 'string', [
                'limit' => 20,
                'default' => 'mensaje',
                'null' => false,
            ])
            ->addColumn('leido_en', 'timestamp', [
                'null' => true,
            ])
            ->update();

        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'DROP CONSTRAINT IF EXISTS "chk_triaje_mensajes_remitente"',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'ADD CONSTRAINT "chk_triaje_mensajes_remitente" '
            . "CHECK (remitente IN ('paciente', 'enfermeria', 'medico'))",
        );
        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'ADD CONSTRAINT "chk_triaje_mensajes_tipo" '
            . "CHECK (tipo IN ('mensaje', 'evento'))",
        );

        $this->table('triaje')
            ->addColumn('idcita', 'integer', [
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('idusuario_enfermera', 'integer', [
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('estado', 'string', [
                'limit' => 20,
                'default' => 'pendiente',
                'null' => false,
            ])
            ->addColumn('completado_en', 'timestamp', [
                'null' => true,
            ])
            ->update();

        $this->execute(
            'CREATE UNIQUE INDEX IF NOT EXISTS "uk_triaje_idcita" '
            . 'ON "public"."triaje" ("idcita")',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'ADD CONSTRAINT "fk_triaje_cita" '
            . 'FOREIGN KEY ("idcita") REFERENCES "public"."cita" ("id_cita") '
            . 'ON DELETE CASCADE ON UPDATE NO ACTION',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'ADD CONSTRAINT "fk_triaje_enfermera" '
            . 'FOREIGN KEY ("idusuario_enfermera") REFERENCES "public"."usuarios" ("id_usuario") '
            . 'ON DELETE SET NULL ON UPDATE NO ACTION',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'ADD CONSTRAINT "chk_triaje_estado" '
            . "CHECK (estado IN ('pendiente', 'completado'))",
        );

        $this->table('notificacion')
            ->addColumn('idcita', 'integer', [
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('tipo_notificacion', 'string', [
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('clave_evento', 'string', [
                'limit' => 100,
                'null' => true,
            ])
            ->addIndex(
                ['idusuario_destino', 'tipo_notificacion', 'clave_evento'],
                ['name' => 'idx_notificacion_evento'],
            )
            ->update();

        $this->execute(
            'ALTER TABLE "public"."notificacion" '
            . 'ADD CONSTRAINT "fk_notificacion_cita" '
            . 'FOREIGN KEY ("idcita") REFERENCES "public"."cita" ("id_cita") '
            . 'ON DELETE CASCADE ON UPDATE NO ACTION',
        );
    }

    /**
     * Revert the triaje workflow fields.
     */
    public function down(): void
    {
        $this->execute(
            'ALTER TABLE "public"."notificacion" '
            . 'DROP CONSTRAINT IF EXISTS "fk_notificacion_cita"',
        );
        $this->table('notificacion')
            ->removeIndex(['idusuario_destino', 'tipo_notificacion', 'clave_evento'])
            ->removeColumn('clave_evento')
            ->removeColumn('tipo_notificacion')
            ->removeColumn('idcita')
            ->update();

        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'DROP CONSTRAINT IF EXISTS "fk_triaje_enfermera"',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'DROP CONSTRAINT IF EXISTS "fk_triaje_cita"',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje" '
            . 'DROP CONSTRAINT IF EXISTS "chk_triaje_estado"',
        );
        $this->execute('DROP INDEX IF EXISTS "public"."uk_triaje_idcita"');
        $this->table('triaje')
            ->removeColumn('completado_en')
            ->removeColumn('estado')
            ->removeColumn('idusuario_enfermera')
            ->removeColumn('idcita')
            ->update();

        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'DROP CONSTRAINT IF EXISTS "chk_triaje_mensajes_remitente"',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'DROP CONSTRAINT IF EXISTS "chk_triaje_mensajes_tipo"',
        );
        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'ADD CONSTRAINT "chk_triaje_mensajes_remitente" '
            . "CHECK (remitente IN ('paciente', 'enfermeria'))",
        );
        $this->table('triaje_mensajes')
            ->removeColumn('leido_en')
            ->removeColumn('tipo')
            ->update();
    }
}
