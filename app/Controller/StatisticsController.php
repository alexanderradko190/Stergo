<?php
App::uses('AppController', 'Controller');
App::uses('Hash', 'Utility');

class StatisticsController extends AppController
{
    public $uses = array('UtmData');

    public function utm_list()
    {
        $limit = 20;

        $page = (int)$this->request->query('page');

        if ($page < 1) {
            $page = 1;
        }

        $allSources = $this->UtmData->find('all', array(
            'fields' => array('DISTINCT UtmData.source'),
            'order' => array('UtmData.source' => 'ASC'),
            'recursive' => -1,
        ));

        $sourceTotal = count($allSources);
        $pageCount = max(1, (int)ceil($sourceTotal / $limit));

        if ($page > $pageCount) {
            $page = $pageCount;
        }

        $offset = ($page - 1) * $limit;
        
        $sourceRows = $this->UtmData->find('all', array(
            'fields' => array('DISTINCT UtmData.source'),
            'order' => array('UtmData.source' => 'ASC'),
            'limit' => $limit,
            'offset' => $offset,
            'recursive' => -1,
        ));

        $sources = Hash::extract($sourceRows, '{n}.UtmData.source');
        $sourceCount = count($sources);
        $tree = array();

        if (!empty($sources)) {
            $rows = $this->UtmData->find('all', array(
                'conditions' => array('UtmData.source' => $sources),
                'order' => array(
                    'UtmData.source' => 'ASC',
                    'UtmData.medium' => 'ASC',
                    'UtmData.campaign' => 'ASC',
                    'UtmData.content' => 'ASC',
                    'UtmData.term' => 'ASC',
                ),
                'recursive' => -1,
            ));

            foreach ($rows as $row) {
                $source = (string)$row['UtmData']['source'];
                $medium = (string)$row['UtmData']['medium'];
                $campaign = (string)$row['UtmData']['campaign'];
                $content = $row['UtmData']['content'] !== null && $row['UtmData']['content'] !== '' ? (string)$row['UtmData']['content'] : 'NULL';
                $term = $row['UtmData']['term'] !== null && $row['UtmData']['term'] !== '' ? (string)$row['UtmData']['term'] : 'NULL';

                if (!isset($tree[$source])) {
                    $tree[$source] = array();
                }
                if (!isset($tree[$source][$medium])) {
                    $tree[$source][$medium] = array();
                }
                if (!isset($tree[$source][$medium][$campaign])) {
                    $tree[$source][$medium][$campaign] = array();
                }
                if (!isset($tree[$source][$medium][$campaign][$content])) {
                    $tree[$source][$medium][$campaign][$content] = array();
                }
                $tree[$source][$medium][$campaign][$content][$term] = true;
            }
        }

        $this->set(compact('tree', 'sourceCount', 'sourceTotal', 'page', 'pageCount'));
    }
}
