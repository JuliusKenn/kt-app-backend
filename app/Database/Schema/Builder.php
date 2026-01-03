<?php

namespace App\Database\Schema;

use Illuminate\Database\Schema\Builder as BaseBuilder;

class Builder extends BaseBuilder
{
    /**
     * Determine if the given table exists.
     *
     * @param  string  $table
     * @return bool
     */
    public function hasTable($table)
    {
        $prefix = $this->connection->getTablePrefix();
        
        // Ensure prefix is always a string
        if (is_array($prefix)) {
            $prefix = '';
        }
        
        $table = (string) $prefix . $table;

        foreach ($this->getTables(false) as $value) {
            if (strtolower($table) === strtolower($value['name'])) {
                return true;
            }
        }

        return false;
    }
}

