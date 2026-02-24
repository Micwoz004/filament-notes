<div
    class="note filament-notes-preview-card"
    style="
        color: {{ $note->color }} !important;
        font-family: '{{ $note->font != 'null' && !empty($note->font) ? str($note->font)->replace('+', ' ') : filament()->getCurrentPanel()->getFontFamily() }}' !important;
    "
>
    @if($note->icon)
        <div style="color: {{$note->color}} !important;">
            <x-filament::icon icon="{{$note->icon}}" class="w-8 h-8 mb-2"  />
        </div>
    @endif
        @if($note->title)
            <h1 class="font-bold text-lg mb-2 filament-note-preview-title">{{ $note->title }}</h1>
        @endif
        <p class="prose text-wrap filament-note-preview-body">
            {!! str($note->body)->markdown()->limit(400)->toString() !!}
        </p>

        @if($note->checklist)
            <div class="my-4 flex flex-col justify-start gap-2 text-sm">
                @foreach($note->checklist as $key=>$checklist)
                    <div class="flex justify-start gap-2">
                        <div class="flex flex-col justify-center items-center">
                            <input wire:change="updateChecklist('{{$key}}')" class="fi-checkbox-input dark:bg-gray-700 rounded border-none bg-white shadow-sm ring-1 transition duration-75 checked:ring-0 focus:ring-2 focus:ring-offset-0 disabled:pointer-events-none disabled:bg-gray-50 disabled:text-gray-50 disabled:checked:bg-current disabled:checked:text-gray-400 dark:disabled:bg-transparent dark:disabled:checked:bg-gray-600 text-primary-600 ring-gray-950/10 focus:ring-primary-600 checked:focus:ring-primary-500/50 dark:text-primary-500 dark:ring-white/20 dark:checked:bg-primary-500 dark:focus:ring-primary-500 dark:checked:focus:ring-primary-400/50 dark:disabled:ring-white/10 fi-ta-record-checkbox" type="checkbox" @if(!empty($checklist)) checked @endif>
                        </div>
                        <div class="flex flex-col justify-center items-center">
                            <h1 class="font-bold">{{ $key }}</h1>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($note->time || $note->date || $note->checklist || $note->user_id)
            <div class="flex justify-between gap-2 py-4 text-sm filament-note-preview-meta">
                <div>
                    @if($note->user_id)
                        <div class="flex justify-start gap-2 filament-note-preview-author">
                            <div class="flex flex-col justify-center items-center">
                                <x-filament::icon icon="heroicon-s-user" class="w-4 h-4" style="color: {{$note->color}} !important;" />
                            </div>
                            <div class="flex flex-col justify-center items-center">
                                <h1 class="font-bold filament-note-preview-author-name">{{ $note->user?->name }}</h1>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="flex justify-end gap-2">
                    @if($note->time)
                        <div x-tooltip="{
                                    content: '{{ $note->time }}',
                                    theme: $store.theme,
                                }" class="flex flex-col justify-center items-center">
                            <span class="flex justify-center">
                                <x-filament::icon icon="heroicon-s-clock" class="w-4 h-4" style="color: {{$note->color}} !important;" />
                            </span>
                        </div>
                    @endif
                    @if($note->date)
                        <div x-tooltip="{
                                content: '{{ $note->date }}',
                                theme: $store.theme,
                            }" class="flex flex-col justify-center items-center">
                        <span class="flex justify-center">
                            <x-filament::icon icon="heroicon-s-calendar-days" class="w-4 h-4" style="color: {{$note->color}} !important;" />
                        </span>
                        </div>
                    @endif
                    @if($note->checklist)
                            @php
                                $checked = 0;
                                $notChecked = 0;
                                foreach ($note->checklist as $item){
                                    if($item){
                                        $checked++;
                                    }
                                    else {
                                        $notChecked++;
                                    }
                                }
                            @endphp
                            <div x-tooltip="{
                                            content: '{{ $checked }}/{{ $checked + $notChecked }}',
                                            theme: $store.theme,
                                        }"  class="flex flex-col justify-center items-center">
                                <div>
                                    <div
                                        @if (\Filament\Support\Facades\FilamentView::hasSpaMode())
                                            ax-load="visible"
                                        @else
                                            ax-load
                                        @endif
                                        wire:ignore
                                        x-ignore
                                        x-data="chart({
                                                type: 'doughnut',
                                                options: {
                                                    plugins: {
                                                        legend: false,
                                                        tooltip: false,
                                                    },
                                                    elements: {
                                                        arc: {
                                                            borderWidth: 0
                                                        }
                                                    },

                                                    scales: {
                                                        x: {
                                                          border: {display: false},
                                                          ticks: {display: false},
                                                          grid: {display: false},
                                                        },
                                                        y: {
                                                          border: {display: false},
                                                          ticks: {display: false},
                                                          grid: {display: false},
                                                        },
                                                    }
                                                },
                                                cachedData: @js($this->getCachedData()),
                                            })"
                                        ax-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('chart', 'filament/widgets') }}"
                                    >
                                        <span class="flex justify-center w-6 h-6" >
                                            <div class="flex flex-col justify-center items-center pt-2 w-6 h-6">
                                                <canvas  class="w-6 h-6" x-ref="canvas" id="checklist_{{ $note->id }}"></canvas>

                                                <span x-ref="backgroundColorElement" class="text-gray-100 dark:text-gray-800"></span>

                                                <span x-ref="borderColorElement" class="text-gray-400"></span>

                                                <span
                                                    x-ref="gridColorElement"
                                                    class="text-gray-200 dark:text-gray-800"
                                                ></span>

                                                <span
                                                    x-ref="textColorElement"
                                                    class="text-gray-500 dark:text-gray-400"
                                                ></span>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>

                        @endif
                </div>
            </div>
        @endif
        @if($note->group || $note->status)
            <div class="flex justify-start gap-2 pb-4 text-sm">
                @if($note->group && filament('filament-notes')->useGroups)
                    <span class="fi-badge fi-size-sm" style="background-color: rgba(148, 163, 184, 0.18); color: {{ $note->color }};">
                        {{ trans('filament-notes::messages.columns.group') }}: {{ $note->group }}
                    </span>
                @endif
                @if($note->status && filament('filament-notes')->useStatus)
                    <span class="fi-badge fi-size-sm" style="background-color: rgba(148, 163, 184, 0.18); color: {{ $note->color }};">
                        {{ trans('filament-notes::messages.columns.status') }}: {{ $note->status }}
                    </span>
                @endif
            </div>
        @endif
</div>

<style>
    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) {
        background: var(--filament-note-background) !important;
        border: 2px solid var(--filament-note-border) !important;
        color: var(--filament-note-color) !important;
    }

    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-header,
    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-content,
    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-footer {
        background: transparent !important;
        border-color: var(--filament-note-border) !important;
    }

    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-close-btn,
    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-ac-icon-btn-action,
    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-ac-link-action {
        color: var(--filament-note-color) !important;
    }

    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-footer {
        border-top-width: 0 !important;
    }

    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-modal-footer-actions {
        justify-content: flex-start !important;
        gap: 0.75rem !important;
        padding-inline-start: 0.25rem !important;
    }

    .fi-modal-window.filament-notes-preview-modal:has(.filament-notes-preview-card) .fi-ac-icon-btn-action {
        font-size: 1rem !important;
    }

    .note {
        line-height: 1.2em;
        font-size: {{$note->font_size}} !important;
    }

    .filament-notes-preview-card {
        position: relative;
        border-radius: 0.5rem;
        overflow-wrap: break-word;
        min-height: 11rem;
        padding: 1.5rem 1.5rem 1.75rem;
    }

    .filament-note-preview-title {
        margin: 0 0 1.125rem !important;
        font-size: 2rem !important;
        line-height: 1.25 !important;
        font-weight: 700 !important;
        color: var(--filament-note-color) !important;
    }

    .filament-note-preview-body {
        margin: 0;
        min-height: 1.5rem;
    }

    .filament-note-preview-meta {
        margin-top: 0.5rem;
        font-size: 1.125rem;
    }

    .filament-note-preview-author {
        gap: 0.625rem !important;
    }

    .filament-note-preview-author svg {
        width: 1rem;
        height: 1rem;
    }

    .filament-note-preview-author-name {
        margin: 0 !important;
        font-size: 1.875rem !important;
        line-height: 1.2 !important;
        font-weight: 700 !important;
        color: var(--filament-note-color) !important;
    }

    .filament-notes-preview-card:after {
        display: block;
        content: "";
        position: absolute;
        width: 110px;
        height: 20px;
        top: -11px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 5px;
        border: 1px solid {{ $note->is_pined ? '#6be38b' : '#fff' }};
        background: {{ $note->is_pined ? 'rgba(107, 227, 139, .6)' : 'rgba(254, 254, 254, .6)' }};
        -webkit-box-shadow: 0px 0 3px rgba(0,0,0,0.1);
        -moz-box-shadow: 0px 0 3px rgba(0,0,0,0.1);
        box-shadow: 0px 0 3px rgba(0,0,0,0.1);
    }
</style>

@if($note->font && $note->font != 'null' && !empty($note->font))
    <link href="https://fonts.googleapis.com/css2?family={{$note->font}}:wght@100..400&display=swap" rel="stylesheet">
@endif
