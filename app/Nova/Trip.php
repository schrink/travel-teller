<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphedByMany;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\MorphMany;


class Trip extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Trip::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'destination';
    public static $group = 'Tours & Trips';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'destination',
        'origin',
        'status',
        'mode_of_travel',
        'type'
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
            BelongsTo::make('User'),

            Text::make('Destination', 'destination'),
            Text::make('Origin', 'origin'),


            Select::make('Status')->options([
                'planned' => 'Planned',
                'ongoing' => 'Ongoing',
                'completed' => 'Completed',
            ])->displayUsingLabels(),

            Select::make('Type')->options([
                'one-way' => 'one-way',
                'two-way' => 'two-way',
            ])->displayUsingLabels(),

            Select::make('Mode of travel')->options([
                'driving' => 'Driving',
                'walking' => 'Walking',
                'public_transport' => 'Public Transport'
            ])->displayUsingLabels(),
            // Dates fields
            DateTime::make('Start Date', 'start_date'),
            DateTime::make('End Date', 'end_date'),

            Code::make('Safety Alerts', 'safety_alerts')->json(),
            Code::make('Weather Updates', 'weather_updates')->json(),


            Code::make('Origin Coordinates', 'origin_coordinates')->json(),
            Code::make('Destination Coordinates', 'destination_coordinates')->json(),

            Code::make('Trip Metadata', 'trip_metadata')->json(),


            // Relationships

            BelongsTo::make('Narration Style', 'narrationStyle', NarrationStyle::class),
            HasMany::make('Segments'),
            MorphMany::make('Narrations'),
            MorphedByMany::make('Preferences', 'preferences', Preference::class),
            MorphMany::make('Reviews'),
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
