<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddTriajeMensajes extends BaseMigration
{
    /**
     * up(): crea la tabla triaje_mensajes con:
     *  - PK id_mensaje (autoIncrement)
     *  - índice compuesto (idcita, creado_en)
     *  - CHECK constraint sobre remitente
     *  - 3 foreign keys (cita, paciente, usuarios)
     */
    public function up(): void
    {
        // 1) Crear tabla, columnas e índice
        $this->table('triaje_mensajes', [
            'id' => false,
            'primary_key' => ['id_mensaje'],
        ])
            ->addColumn('id_mensaje', 'integer', [
                'autoIncrement' => true,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idcita', 'integer', [
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('dni', 'string', [
                'limit' => 8,
                'null' => false,
            ])
            ->addColumn('idusuario_remitente', 'integer', [
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('remitente', 'string', [
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('mensaje', 'text', [
                'null' => false,
            ])
            ->addColumn('creado_en', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'null' => false,
            ])
            ->addIndex(['idcita', 'creado_en'], [
                'name' => 'idx_triaje_mensajes_cita_creado',
            ])
            ->create();

        // 2) CHECK constraint (PostgreSQL)
        $this->execute(
            'ALTER TABLE "public"."triaje_mensajes" '
            . 'ADD CONSTRAINT "chk_triaje_mensajes_remitente" '
            . "CHECK (remitente IN ('paciente', 'enfermeria'))"
        );

        // 3) Foreign keys con la firma clásica de CakePHP 5
        $this->table('triaje_mensajes')
            ->addForeignKey(
                'idcita',
                'cita',
                'id_cita',
                [
                    'delete' => 'CASCADE',
                    'update' => 'NO_ACTION',
                    'constraint' => 'fk_triaje_mensajes_cita',
                ]
            )
            ->addForeignKey(
                'dni',
                'paciente',
                'dni',
                [
                    'delete' => 'CASCADE',
                    'update' => 'NO_ACTION',
                    'constraint' => 'fk_triaje_mensajes_paciente',
                ]
            )
            ->addForeignKey(
                'idusuario_remitente',
                'usuarios',
                'id_usuario',
                [
                    'delete' => 'SET_NULL',
                    'update' => 'NO_ACTION',
                    'constraint' => 'fk_triaje_mensajes_usuario',
                ]
            )
            ->update();
    }

    /**
     * down(): elimina la tabla (PostgreSQL elimina también índices y FKs asociados).
     */
    public function down(): void
    {
        $this->table('triaje_mensajes')->drop()->save();
    }
}