<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Date;


class Geoname extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Geoname::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';
    public static $group = 'Locations & Routes';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'geonameid',
        'name',
        'alternatenames'

    ];



    /**
     * Get the fields displayed by the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make(__('ID'), 'geonameid')->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:200'),

            Text::make('Ascii Name', 'asciiname')
                ->sortable()
                ->rules('required', 'max:200'),

            Textarea::make('Alternate Names', 'alternatenames')
                ->rows(3)
                ->alwaysShow(),

            Number::make('Latitude')
                ->sortable()
                ->rules('required'),

            Number::make('Longitude')
                ->sortable()
                ->rules('required'),

            Text::make('Feature Class', 'feature_class')
                ->sortable()
                ->rules('required', 'max:1'),

            Text::make('Feature Code', 'feature_code')
                ->sortable()
                ->rules('required', 'max:10'),

            Text::make('Country Code', 'country_code')
                ->sortable()
                ->rules('required', 'max:2'),

            Text::make('CC2', 'cc2')
                ->sortable()
                ->rules('max:200'),

            Text::make('Admin1 Code', 'admin1_code')
                ->sortable()
                ->rules('max:20'),

            Text::make('Admin2 Code', 'admin2_code')
                ->sortable()
                ->rules('max:80'),

            Text::make('Admin3 Code', 'admin3_code')
                ->sortable()
                ->rules('max:20'),

            Text::make('Admin4 Code', 'admin4_code')
                ->sortable()
                ->rules('max:20'),

            Number::make('Population')
                ->sortable()
                ->rules('required'),

            Number::make('Elevation', 'elevation')
                ->sortable(),

            Number::make('DEM', 'dem')
                ->sortable()
                ->rules('required'),

            Text::make('Timezone', 'timezone')
                ->sortable()
                ->rules('required', 'max:40'),

            Date::make('Modification Date', 'modification_date')
                ->sortable()
                ->rules('required'),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}
