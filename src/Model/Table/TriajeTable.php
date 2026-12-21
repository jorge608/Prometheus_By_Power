<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class TriajeTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('triaje');
        $this->setDisplayField('id_triaje');
        $this->setPrimaryKey('id_triaje');

        $this->belongsTo('Paciente', [
            'className' => 'Paciente',
            'foreignKey' => 'dni',
            'targetForeignKey' => 'dni',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Cita', [
            'foreignKey' => 'idcita',
            'bindingKey' => 'id_cita',
            'joinType' => 'LEFT',
        ]);

        $this->belongsTo('Enfermera', [
            'className' => 'Usuarios',
            'foreignKey' => 'idusuario_enfermera',
            'bindingKey' => 'id_usuario',
            'joinType' => 'LEFT',
        ]);

        $this->hasMany('FichasAtencion', [
            'foreignKey' => 'idtriaje',
            'dependent' => false,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('dni')
            ->maxLength('dni', 8)
            ->requirePresence('dni', 'create')
            ->notEmptyString('dni');

        $validator
            ->integer('idcita')
            ->allowEmptyString('idcita');

        $validator
            ->integer('idusuario_enfermera')
            ->allowEmptyString('idusuario_enfermera');

        $validator
            ->numeric('peso')
            ->requirePresence('peso', 'create')
            ->notEmptyString('peso');

        $validator
            ->numeric('altura')
            ->requirePresence('altura', 'create')
            ->notEmptyString('altura');

        $validator
            ->integer('frecuencia_cardiaca')
            ->requirePresence('frecuencia_cardiaca', 'create')
            ->notEmptyString('frecuencia_cardiaca');

        $validator
            ->integer('frecuencia_respiratoria')
            ->requirePresence('frecuencia_respiratoria', 'create')
            ->notEmptyString('frecuencia_respiratoria');

        $validator
            ->numeric('temperatura')
            ->requirePresence('temperatura', 'create')
            ->notEmptyString('temperatura');

        $validator
            ->scalar('observaciones')
            ->allowEmptyString('observaciones');

        $validator
            ->scalar('estado')
            ->maxLength('estado', 20)
            ->allowEmptyString('estado')
            ->inList('estado', ['pendiente', 'completado'], __('Estado de triaje inválido.'));

        $validator
            ->dateTime('completado_en')
            ->allowEmptyDateTime('completado_en');

        return $validator;
    }
}