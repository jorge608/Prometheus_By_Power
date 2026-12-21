<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class IndicacionProcedimientoTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('indicacion_procedimiento');
        $this->setDisplayField('nombre_procedimiento');
        $this->setPrimaryKey('id_procedimiento');

        $this->belongsTo('FichasAtencion', [
            'foreignKey' => 'idficha',
            'targetForeignKey' => 'id_ficha',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->integer('idficha')->requirePresence('idficha', 'create')->notEmptyString('idficha')
            ->scalar('dni')->maxLength('dni', 8)->requirePresence('dni', 'create')->notEmptyString('dni')
            ->integer('idmedico')->requirePresence('idmedico', 'create')->notEmptyString('idmedico')
            ->scalar('nombre_procedimiento')->maxLength('nombre_procedimiento', 150)
                ->requirePresence('nombre_procedimiento', 'create')->notEmptyString('nombre_procedimiento')
            ->scalar('indicaciones')->requirePresence('indicaciones', 'create')->notEmptyString('indicaciones')
            ->scalar('estado')->notEmptyString('estado')
            ->dateTime('fecha_indicacion')->notEmptyDateTime('fecha_indicacion');
    }

}
