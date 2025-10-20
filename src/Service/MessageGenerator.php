<?php

namespace App\Service;

class MessageGenerator

{

    public $a;

    public function __construct($a)
    {
        $this->a = $a;
    }

    public function getHappyMessage()

    {

        $messages = [

            'Believe you can and you are halfway there',

            'The best way to predict the future is to create it.',

            'Every day may not be good... but there’s something good in every day ! ',

            'Great work! Keep going!',

        ];



        $index = array_rand($messages);



        return $messages[$index] . $this->a;
    }
}
