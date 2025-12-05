<?php

namespace App\Support;

class TextValidator
{
    protected string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function isValid(): bool
    {
        $balance = 0;

        foreach (str_split($this->code) as $char) {
            if ($char === '{') {
                $balance++;
            } elseif ($char === '}') {
                $balance--;
            }

            if ($balance < 0) {
                return false;
            }
        }

        if ($balance === 0) {
            return true;
        } else {
            return false;
        }
    }
}
