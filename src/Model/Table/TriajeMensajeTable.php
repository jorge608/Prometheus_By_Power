<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class TriajeMensajeTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('triaje_mensajes');
        $this->setDisplayField('id_mensaje');
        $this->setPrimaryKey('id_mensaje');
        $this->setEntityClass('App\Model\Entity\TriajeMensaje');

        // belongsTo: foreignKey = columna en triaje_mensajes
        //            bindingKey = columna en la tabla referenciada
        $this->belongsTo('Cita', [
            'foreignKey' => 'idcita',
            'bindingKey' => 'id_cita',
            'joinType' => 'LEFT',
        ]);

        $this->belongsTo('Paciente', [
            'foreignKey' => 'dni',
            'bindingKey' => 'dni',
            'joinType' => 'LEFT',
        ]);

        $this->belongsTo('Usuarios', [
            'foreignKey' => 'idusuario_remitente',
            'bindingKey' => 'id_usuario',
            'joinType' => 'LEFT',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('idcita')
            ->requirePresence('idcita', 'create')
            ->notEmptyString('idcita');

        $validator
            ->scalar('dni')
            ->maxLength('dni', 8)
            ->requirePresence('dni', 'create')
            ->notEmptyString('dni');

        $validator
            ->integer('idusuario_remitente')
            ->allowEmptyString('idusuario_remitente');

        $validator
            ->scalar('remitente')
            ->maxLength('remitente', 20)
            ->requirePresence('remitente', 'create')
            ->notEmptyString('remitente')
            ->inList('remitente', ['paciente', 'enfermeria', 'medico'], __('Remitente inválido.'));

        $validator
            ->scalar('tipo')
            ->maxLength('tipo', 20)
            ->notEmptyString('tipo')
            ->inList('tipo', ['mensaje', 'evento'], __('Tipo de mensaje inválido.'));

        $validator
            ->scalar('mensaje')
            ->requirePresence('mensaje', 'create')
            ->notEmptyString('mensaje');

        $validator
            ->dateTime('leido_en')
            ->allowEmptyDateTime('leido_en');

        return $validator;
    }
}