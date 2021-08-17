<?php

namespace App\Rules\MKKS;

use Illuminate\Contracts\Validation\Rule;

class ValidatorIsDraf implements Rule
{
    private $id;
    private $model;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($model, $id)
    {
        $this->model = $model;
        $this->id = $id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $model = $this->model->find($this->id);
        
        if ($model->status_konten == 0)
            return false;
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Draf tidak bisa distore, silahkan klik melalui opsi kirim di dropdown actions !';
    }
}
