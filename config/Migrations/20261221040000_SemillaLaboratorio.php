<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class SemillaLaboratorio extends BaseMigration
{
    public function up(): void
    {
        $this->execute(
            "CREATE OR REPLACE FUNCTION fn_llave_solo_roles_permitidos() "
            . "RETURNS trigger LANGUAGE plpgsql AS $$ "
            . "DECLARE v_rol varchar(30); BEGIN "
            . "SELECT nombre_rol INTO v_rol FROM roles WHERE id_rol = NEW.idrol; "
            . "IF v_rol NOT IN ('medico','recepcionista','enfermeria','laboratorio') THEN "
            . "RAISE EXCEPTION 'Rol no permitido para llaves: %', v_rol; END IF; "
            . "RETURN NEW; END $$"
        );
        $this->execute(
            "INSERT INTO usuarios (usuario, email, password, idrol, activo) "
            . "VALUES ('laboratorio01', 'laboratorio01@clinica.local', "
            . "crypt('123456', gen_salt('bf', 10)), "
            . "(SELECT id_rol FROM roles WHERE nombre_rol = 'laboratorio' LIMIT 1), true) "
            . "ON CONFLICT (email) DO NOTHING"
        );
        $this->execute(
            "INSERT INTO llaves_acceso (llave, idrol, usada, id_usuario) "
            . "SELECT 'LAB-001', "
            . "(SELECT id_rol FROM roles WHERE nombre_rol = 'laboratorio' LIMIT 1), "
            . "true, (SELECT id_usuario FROM usuarios WHERE usuario = 'laboratorio01' LIMIT 1) "
            . "WHERE NOT EXISTS (SELECT 1 FROM llaves_acceso WHERE llave = 'LAB-001')"
        );
    }

    public function down(): void
    {
        $this->execute("DELETE FROM llaves_acceso WHERE llave = 'LAB-001'");
        $this->execute("DELETE FROM usuarios WHERE usuario = 'laboratorio01'");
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
