<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphedByMany;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\MorphMany;
use Laravel\Nova\Http\Requests\NovaRequest;

class WalkingTour extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\WalkingTour::class;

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
        'id',
        'name',
        'type',
        'description',
        'duration',
        'start_point',
        'end_point',
        'Creator',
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


            BelongsTo::make('Activity'),

            Select::make('Type')->options([
                'ai' => 'AI',
                'curated' => 'Curated',
            ]),

            Text::make('Name'),
            Text::make('Image Url', 'image_url'),
            Textarea::make('Description'),
            Text::make('Duration'),
            Text::make('Start Point', 'start_point'),
            Text::make('End Point', 'end_point'),
            Text::make('Audio Guide Link', 'audio_guide_link'),
            BelongsTo::make('Creator', 'creator', User::class),
            Number::make('Rating')->min(0)->max(5)->step(0.1)->nullable(),

            // Relationships
            MorphMany::make('Narrations', 'narrations', Narration::class),
            MorphedByMany::make('Preferences', 'preferences', Preference::class),

            MorphMany::make('Reviews', 'reviews', Review::class),
            MorphMany::make('Routes', 'route', Route::class),
            MorphMany::make('Visits', 'visits', VisitedHistory::class),

            // Timestamps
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
