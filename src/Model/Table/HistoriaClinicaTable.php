<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HistoriaClinica Model
 *
 * @property \App\Model\Table\PacienteTable&\Cake\ORM\Association\BelongsTo $Paciente
 * @property \App\Model\Table\FichasAtencionTable&\Cake\ORM\Association\HasMany $FichasAtencion
 */
class HistoriaClinicaTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('historia_clinica');
        $this->setDisplayField('codigo_historia');
        $this->setPrimaryKey('id_historia');

        $this->belongsTo('Paciente', [
            'className' => 'Paciente',
            'foreignKey' => 'dni',
            'targetForeignKey' => 'dni',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('FichasAtencion', [
            'className' => 'FichasAtencion',
            'foreignKey' => 'idhistoria',
            'dependent' => true,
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
            ->scalar('codigo_historia')
            ->maxLength('codigo_historia', 20)
            ->requirePresence('codigo_historia', 'create')
            ->notEmptyString('codigo_historia');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['dni']), ['errorField' => 'dni']);
        $rules->add($rules->isUnique(['codigo_historia']), ['errorField' => 'codigo_historia']);

        return $rules;
    }
}