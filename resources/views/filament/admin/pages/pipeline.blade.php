<x-filament-panels::page>
    <div class="mb-6">
        {{ $this->form }}
    </div>

    @if($this->getVacancy())
        <div class="flex gap-4 overflow-x-auto pb-4" x-data="pipelineBoard()">
            @foreach($this->getApplicationsByStage() as $stageKey => $stageData)
                <div class="flex-shrink-0 w-72 bg-gray-50 dark:bg-gray-800 rounded-lg p-3"
                     x-on:dragover.prevent
                     x-on:drop="dropApplication($event, '{{ $stageKey }}')">

                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-300">
                            {{ $stageData['status']->label() }}
                        </h3>
                        <span class="px-2 py-1 text-xs rounded-full bg-{{ $stageData['status']->color() }}-100 text-{{ $stageData['status']->color() }}-800 dark:bg-{{ $stageData['status']->color() }}-900 dark:text-{{ $stageData['status']->color() }}-200">
                            {{ $stageData['applications']->count() }}
                        </span>
                    </div>

                    <div class="space-y-2 min-h-[200px]">
                        @foreach($stageData['applications'] as $application)
                            <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow-sm cursor-move border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow"
                                 draggable="true"
                                 x-on:dragstart="startDrag($event, {{ $application->id }})"
                                 x-on:dragend="endDrag()">

                                <div class="flex items-start justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-gray-900 dark:text-white truncate">
                                            {{ $application->candidate->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                            {{ $application->candidate->email }}
                                        </p>
                                    </div>

                                    @if($application->screening_score !== null)
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full
                                            @if($application->screening_score >= 70) bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @elseif($application->screening_score >= 40) bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                            @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                            @endif">
                                            {{ number_format($application->screening_score, 0) }}%
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                    <span>{{ $application->created_at->diffForHumans() }}</span>
                                </div>

                                <div class="mt-2 flex gap-1">
                                    <a href="{{ route('filament.admin.resources.applications.view', $application) }}"
                                       class="text-xs text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <x-heroicon-o-briefcase class="mx-auto h-12 w-12 text-gray-400" />
            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No vacancy selected</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select a vacancy to view its application pipeline.</p>
        </div>
    @endif

    <script>
        function pipelineBoard() {
            return {
                draggedId: null,

                startDrag(event, id) {
                    this.draggedId = id;
                    event.dataTransfer.effectAllowed = 'move';
                    event.target.classList.add('opacity-50');
                },

                endDrag(event) {
                    if (event && event.target) {
                        event.target.classList.remove('opacity-50');
                    }
                },

                dropApplication(event, newStatus) {
                    if (this.draggedId) {
                        @this.call('moveApplication', this.draggedId, newStatus);
                        this.draggedId = null;
                    }
                }
            }
        }
    </script>
</x-filament-panels::page>
