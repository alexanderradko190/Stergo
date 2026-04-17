<?php
App::uses('AppModel', 'Model');

class UtmData extends AppModel
{
    public $useTable = 'utm_data';

    public $validate = array(
        'source' => array(
            'rule' => 'notBlank',
            'required' => true,
            'allowEmpty' => false,
        ),
        'medium' => array(
            'rule' => 'notBlank',
            'required' => true,
            'allowEmpty' => false,
        ),
        'campaign' => array(
            'rule' => 'notBlank',
            'required' => true,
            'allowEmpty' => false,
        ),
    );
}
