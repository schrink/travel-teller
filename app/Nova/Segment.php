<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\MorphMany;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Code;

use Laravel\Nova\Http\Requests\NovaRequest;

class Segment extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Segment::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'title';
    public static $group = 'Tours & Trips';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'origin',
        'destination',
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
            ID::make(__('ID'), 'id')->sortable(),

            BelongsTo::make('Trip', 'trip', Trip::class),

            Select::make('Type')
                ->options([
                    'go' => 'Go',
                    'stay' => 'Stay',
                    'return' => 'Return',
                ])
                ->sortable()
                ->rules('required'),

            Select::make('Status')
                ->options([
                    'planned' => 'Planned',
                    'ongoing' => 'Ongoing',
                    'completed' => 'Completed',
                ])
                ->sortable()
                ->rules('required'),

            Select::make('Mode')
                ->options([
                    'driving' => 'Driving',
                    'walking' => 'Walking',
                    'flying' => 'Flying',
                    'public_transport' => 'Public Transport',
                    'cycling' => 'Cycling'
                ])
                ->nullable()
                ->sortable(),

            DateTime::make('Start Date', 'start_date')
                ->sortable(),

            DateTime::make('End Date', 'end_date')
                ->sortable(),

            Text::make('Origin')
                ->sortable()
                ->rules('required', 'max:255'),

            Code::make('Origin Coordinates', 'origin_coordinates'),

            Text::make('Destination')
                ->sortable()
                ->rules('required', 'max:255'),

            Code::make('Destination Coordinates', 'destination_coordinates'),

            MorphMany::make('Narrations', 'narrations', Narration::class),

            MorphMany::make('Routes', 'route', Route::class),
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
