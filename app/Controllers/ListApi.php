<?php

namespace App\Controllers;

class ListApi extends BaseController
{
    public function index()
    {
        $data = [
            'child' => 'List API IS',
            'js' => ''
        ];
        return view('listApiIS', $data);
    }
}
