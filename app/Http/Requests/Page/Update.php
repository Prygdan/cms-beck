<?php

namespace App\Http\Requests\Page;

class Update extends Store
{
    protected function slugUniqueRule()
    {
        return parent::slugUniqueRule()->ignore($this->page->id);
    }
}
