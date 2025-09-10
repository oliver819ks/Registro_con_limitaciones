<?php
function limitar_peticiones($key, $limit, $period){
    $filename = "BLOQUEOS/".hash("sha256",$key).".txt";

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $data = [];
    if(file_exists($filename)){
        $data = json_decode(file_get_contents($filename),true);
    }

    $current_time = time();

    if(isset($data[$ip]) && $current_time - $data[$ip]['last_access_time'] >= $period){
        $data[$ip]['count'] = 0;
    }

    if(!isset($data[$ip])){
        $data[$ip] = ['count'=>0,'last_access_time'=>0];
    }

    if($data[$ip]['count'] >= $limit){
        $wait = $period - ($current_time - $data[$ip]['last_access_time']);
        return [
            "status"=>"blocked",
            "wait"=>$wait,
            "count"=>$data[$ip]['count'],
            "limit"=>$limit
        ];
    }

    $data[$ip]['count']++;
    $data[$ip]['last_access_time'] = $current_time;

    file_put_contents($filename,json_encode($data));

    return [
        "status"=>"ok",
        "count"=>$data[$ip]['count'],
        "limit"=>$limit
    ];
}
