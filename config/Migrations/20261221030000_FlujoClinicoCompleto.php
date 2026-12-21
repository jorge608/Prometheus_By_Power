<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class FlujoClinicoCompleto extends BaseMigration
{
    public function up(): void
    {
        $this->table('orden_examen')
            ->addColumn('idtipo_examen', 'integer', [
                'default' => null,
                'limit' => 10,
                'null' => true,
            ])
            ->addColumn('observaciones', 'text', [
                'default' => null,
                'null' => true,
            ])
            ->addForeignKey('idtipo_examen', 'tipo_examen', 'id_tipo_examen', [
                'delete' => 'NO_ACTION',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_orden_tipo_examen',
            ])
            ->update();

        $this->table('indicacion_procedimiento', [
            'id' => false,
            'primary_key' => ['id_procedimiento'],
        ])
            ->addColumn('id_procedimiento', 'integer', [
                'autoIncrement' => true,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('idficha', 'integer', ['limit' => 10, 'null' => false])
            ->addColumn('dni', 'string', ['limit' => 8, 'null' => false])
            ->addColumn('idmedico', 'integer', ['limit' => 10, 'null' => false])
            ->addColumn('nombre_procedimiento', 'string', ['limit' => 150, 'null' => false])
            ->addColumn('indicaciones', 'text', ['null' => false])
            ->addColumn('estado', 'string', [
                'default' => 'Pendiente',
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('fecha_indicacion', 'timestampfractional', [
                'default' => 'CURRENT_TIMESTAMP',
                'precision' => 6,
                'scale' => 6,
                'null' => false,
            ])
            ->addForeignKey('idficha', 'fichas_atencion', 'id_ficha', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_indicacion_ficha',
            ])
            ->addForeignKey('dni', 'paciente', 'dni', [
                'delete' => 'NO_ACTION',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_indicacion_paciente',
            ])
            ->addForeignKey('idmedico', 'medico', 'id_medico', [
                'delete' => 'NO_ACTION',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_indicacion_medico',
            ])
            ->create();

        $this->execute(
            "INSERT INTO roles (nombre_rol) VALUES ('laboratorio') "
            . "ON CONFLICT (nombre_rol) DO NOTHING"
        );
        $this->execute(
            "CREATE OR REPLACE FUNCTION fn_llave_solo_roles_permitidos() "
            . "RETURNS trigger LANGUAGE plpgsql AS $$ "
            . "DECLARE v_rol varchar(30); BEGIN "
            . "SELECT nombre_rol INTO v_rol FROM roles WHERE id_rol = NEW.idrol; "
            . "IF v_rol NOT IN ('medico','recepcionista','enfermeria','laboratorio') THEN "
            . "RAISE EXCEPTION 'Rol no permitido para llaves: %', v_rol; END IF; "
            . "RETURN NEW; END $$"
        );
    }

    public function down(): void
    {
        $this->table('indicacion_procedimiento')->drop()->save();
        $this->table('orden_examen')
            ->dropForeignKey('idtipo_examen')
            ->removeColumn('idtipo_examen')
            ->removeColumn('observaciones')
            ->update();
        $this->execute("DELETE FROM roles WHERE nombre_rol = 'laboratorio'");
        $this->execute(
            "CREATE OR REPLACE FUNCTION fn_llave_solo_roles_permitidos() "
            . "RETURNS trigger LANGUAGE plpgsql AS $$ "
            . "DECLARE v_rol varchar(30); BEGIN "
            . "SELECT nombre_rol INTO v_rol FROM roles WHERE id_rol = NEW.idrol; "
            . "IF v_rol NOT IN ('medico','recepcionista','enfermeria') THEN "
            . "RAISE EXCEPTION 'Rol no permitido para llaves: %', v_rol; END IF; "
            . "RETURN NEW; END $$"
        );
    }
}
