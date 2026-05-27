<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\NominalPresetModel;
use CodeIgniter\HTTP\ResponseInterface;

class ApiController extends BaseController
{
    public function presets(): ResponseInterface
    {
        $type    = $this->request->getGet('type') ?? 'both';
        $presets = (new NominalPresetModel())->getActive($type);
        return $this->response->setJSON($presets);
    }

    public function summary(): ResponseInterface
    {
        $dateFrom = $this->request->getGet('date_from') ?? date('Y-m-01');
        $dateTo   = $this->request->getGet('date_to') ?? date('Y-m-t');
        $summary  = (new TransactionModel())->getSummary($dateFrom, $dateTo);
        return $this->response->setJSON($summary);
    }

    public function chartData(): ResponseInterface
    {
        $month = $this->request->getGet('month') ?? date('Y-m');
        $data  = (new TransactionModel())->getChartData($month);
        return $this->response->setJSON($data);
    }
}
