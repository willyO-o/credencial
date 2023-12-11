<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Validator::extend('one_not_empty', function ($attribute, $value, $parameters, $validator) {
            $otherAttribute = $parameters[0];
            return !empty($value) || !empty($validator->getData()[$otherAttribute]);
        });

        Validator::replacer('one_not_empty', function ($message, $attribute, $rule, $parameters) {
            $otherAttribute = $parameters[0];
            return str_replace(':other', $otherAttribute, $message);
        });

        Validator::extend('unique_relationship', function ($attribute, $value, $parameters, $validator) {


            $table = $parameters[0];
            $query = DB::table($table);
            $query->where($attribute, $value);

            for ($i = 1; $i < count($parameters); $i++) {
                $query->where($parameters[$i], $validator->getData()[$parameters[$i]]);
            }


            return !$query->exists();

        });


    }
}
