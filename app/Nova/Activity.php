<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\MorphedByMany;
use Laravel\Nova\Fields\MorphMany;
use Laravel\Nova\Fields\MorphToMany;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Activity extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Activity::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';
    public static $group = 'Tours & Trips';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',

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
            ID::make()->sortable(),

            Text::make('Name'),
            BelongsTo::make('User'),
            BelongsTo::make('ActivityType'),
            BelongsTo::make('Segment'),
            BelongsTo::make('POI', 'poi', Poi::class),

            MorphMany::make('Narrations'),
            MorphedByMany::make('Preferences', 'preferences', Preference::class),
            MorphMany::make('Reviews'),
            MorphMany::make('Routes', 'route', Route::class),
            MorphMany::make('Visits', 'visits', VisitedHistory::class),

            HasOne::make('WalkingTour'),

            Select::make('Status')->options([
                'planned' => 'Planned',
                'ongoing' => 'Ongoing',
                'completed' => 'Completed',
            ])->sortable(),

            DateTime::make('Start Time', 'start_time'),
            DateTime::make('End Time', 'end_time'),

            DateTime::make('Created At', 'created_at')->onlyOnDetail(),
            DateTime::make('Updated At', 'updated_at')->onlyOnDetail(),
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
