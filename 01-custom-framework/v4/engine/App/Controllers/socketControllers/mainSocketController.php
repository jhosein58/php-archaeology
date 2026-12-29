<?php

namespace Lava\App\Controllers\socketControllers;
use Lava\library\webSocketServer\socketHelper;

class mainSocketController extends socketHelper
{
    public function onOpen($conn): void
    {
        $this->newConnection($conn);

        if ($GLOBALS['list'] == []) {
            $GLOBALS['list'][] = $conn;
            echo 1 . PHP_EOL;
        } else {
            foreach ($GLOBALS['list'] as $key => $client) {
                $room_id = rand();
                $GLOBALS['room'][$room_id] = ['p1' => $conn, 'p2' => $client, 'p' => rand(1, 2), 'game' => '0.0.0.0.0.0.0.0.0'];

                $conn->send(json_encode([
                    'type' => 'client-conf',
                    'room_id' => $room_id,
                    'player' => 1,
                    'p' => $GLOBALS['room'][$room_id]['p']
                ]));
                $client->send(json_encode([
                    'type' => 'client-conf',
                    'room_id' => $room_id,
                    'player' => 2,
                    'p' => $GLOBALS['room'][$room_id]['p']
                ]));
                unset($GLOBALS['list'][$key]);
                echo 2 . PHP_EOL;
                break;
            }
        }
    }
    public function onMessage($from, $msg): void
    {
        $data = json_decode($msg, true);

        if ($data['type'] == 'reset') {
            $GLOBALS['room'][$data['room_id']]['game'] = '0.0.0.0.0.0.0.0.0';

            $GLOBALS['room'][$data['room_id']]['p1']->send(json_encode([
                'type' => 'gc',
                'b1' => '⁮⁮ ⁮⁮',
                'b2' => '⁮⁮ ⁮⁮',
                'b3' => '⁮⁮ ⁮⁮',
                'b4' => '⁮⁮ ⁮⁮',
                'b5' => '⁮⁮ ⁮⁮',
                'b6' => '⁮⁮ ⁮⁮',
                'b7' => '⁮⁮ ⁮⁮',
                'b8' => '⁮⁮ ⁮⁮',
                'b9' => '⁮⁮ ⁮⁮',
                'p' => $GLOBALS['room'][$data['room_id']]['p']
            ]));
            $GLOBALS['room'][$data['room_id']]['p2']->send(json_encode([
                'type' => 'gc',
                'b1' => '⁮⁮ ⁮⁮',
                'b2' => '⁮⁮ ⁮⁮',
                'b3' => '⁮⁮ ⁮⁮',
                'b4' => '⁮⁮ ⁮⁮',
                'b5' => '⁮⁮ ⁮⁮',
                'b6' => '⁮⁮ ⁮⁮',
                'b7' => '⁮⁮ ⁮⁮',
                'b8' => '⁮⁮ ⁮⁮',
                'b9' => '⁮⁮ ⁮⁮',
                'p' => $GLOBALS['room'][$data['room_id']]['p']
            ]));
        }
        if ($data['type'] == 'game') {
            $room_id = $data['room_id'];

            if ($data['p'] == $GLOBALS['room'][$room_id]['p']) {
                $g = explode('.', $GLOBALS['room'][$room_id]['game']);

                if ($GLOBALS['room'][$room_id]['p'] == 1) {
                    $g[$data['num'] - 1] = 'O';
                }
                if ($GLOBALS['room'][$room_id]['p'] == 2) {
                    $g[$data['num'] - 1] = 'X';
                }

                $GLOBALS['room'][$room_id]['game'] = implode('.', $g);

                if ($GLOBALS['room'][$room_id]['p'] == 1) {
                    $GLOBALS['room'][$room_id]['p'] = 2;
                } else {
                    $GLOBALS['room'][$room_id]['p'] = 1;
                }
                $GLOBALS['room'][$room_id]['p1']->send(json_encode([
                    'type' => 'gc',
                    'b1' => $g[0] == 0 ? '⁮⁮ ⁮⁮' : $g[0],
                    'b2' => $g[1] == 0 ? '⁮⁮ ⁮⁮' : $g[1],
                    'b3' => $g[2] == 0 ? '⁮⁮ ⁮⁮' : $g[2],
                    'b4' => $g[3] == 0 ? '⁮⁮ ⁮⁮' : $g[3],
                    'b5' => $g[4] == 0 ? '⁮⁮ ⁮⁮' : $g[4],
                    'b6' => $g[5] == 0 ? '⁮⁮ ⁮⁮' : $g[5],
                    'b7' => $g[6] == 0 ? '⁮⁮ ⁮⁮' : $g[6],
                    'b8' => $g[7] == 0 ? '⁮⁮ ⁮⁮' : $g[7],
                    'b9' => $g[8] == 0 ? '⁮⁮ ⁮⁮' : $g[8],
                    'p' => $GLOBALS['room'][$room_id]['p']
                ]));
                $GLOBALS['room'][$room_id]['p2']->send(json_encode([
                    'type' => 'gc',
                    'b1' => $g[0] == 0 ? '⁮⁮ ⁮⁮' : $g[0],
                    'b2' => $g[1] == 0 ? '⁮⁮ ⁮⁮' : $g[1],
                    'b3' => $g[2] == 0 ? '⁮⁮ ⁮⁮' : $g[2],
                    'b4' => $g[3] == 0 ? '⁮⁮ ⁮⁮' : $g[3],
                    'b5' => $g[4] == 0 ? '⁮⁮ ⁮⁮' : $g[4],
                    'b6' => $g[5] == 0 ? '⁮⁮ ⁮⁮' : $g[5],
                    'b7' => $g[6] == 0 ? '⁮⁮ ⁮⁮' : $g[6],
                    'b8' => $g[7] == 0 ? '⁮⁮ ⁮⁮' : $g[7],
                    'b9' => $g[8] == 0 ? '⁮⁮ ⁮⁮' : $g[8],
                    'p' => $GLOBALS['room'][$room_id]['p']
                ]));
            }
        }
    }
    public function onClose($conn): void
    {
    }
}
