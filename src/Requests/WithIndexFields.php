<?php

namespace Maatwebsite\LaravelNovaExcel\Requests;

use Illuminate\Support\Collection;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Resource;

trait WithIndexFields
{
    /**
     * @param  \Laravel\Nova\Resource  $resource
     * @return array
     */
    public function indexFields(Resource $resource): array
    {
        return $this->resourceFields($resource)->map(function (Field $field) {
            // Nova 5 renamed the boolean "is this field computed" check to isComputed()
            // and repurposed computed() into a fluent setter. Nova 4 still only has computed().
            $isComputed = method_exists($field, 'isComputed') ? $field->isComputed() : $field->computed();

            if (!$isComputed) {
                return $field->attribute;
            }

            return $field->name;
        })->unique()->all();
    }

    /**
     * @param  \Laravel\Nova\Resource  $resource
     * @return Collection|Field[]
     */
    abstract public function resourceFields(Resource $resource): Collection;
}
