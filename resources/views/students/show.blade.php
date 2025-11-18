<x-app-layout>
    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('students') }}" 
                   class="flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Back to Student List
                </a>
                <h2 class="text-2xl font-semibold text-foreground">Student Profile: {{ $student['name'] }}</h2>
            </div>
            <button class="inline-flex items-center justify-center h-10 px-4 py-2 bg-background border text-foreground hover:bg-accent gap-2 rounded-md text-sm">
                Add Note
            </button>
        </div>

        <div class="bg-card rounded-xl border border-border shadow-sm">
            <div class="p-6 border-b border-border">
                <h3 class="text-lg font-semibold text-foreground">Student Information</h3>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-2xl font-medium">
                            {{ $student['name'][0] }}
                        </div>
                        <div>
                            <h4 class="font-semibold text-foreground">{{ $student['name'] }}</h4>
                            <p class="text-muted-foreground text-sm">{{ $student['id'] }}</p>
                        </div>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Email</dt>
                        <dd class="text-foreground">{{ $student['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Phone</dt>
                        <dd class="text-foreground">{{ $student['phone'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Grade</dt>
                        <dd class="text-foreground">{{ $student['grade'] }}</dd>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Risk Level</dt>
                        <dd class="mt-1">
                            @if ($student['riskLevel'] == 'low')
                                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-3 py-1 text-base font-medium text-green-700">Low Risk</span>
                            @elseif ($student['riskLevel'] == 'medium')
                                <span class="inline-flex items-center gap-1 rounded-full bg-yellow-50 px-3 py-1 text-base font-medium text-yellow-700">Medium Risk</span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-3 py-1 text-base font-medium text-red-700">High Risk</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                        <dd class="mt-1">
                            @if ($student['status'] == 'active')
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-base font-medium text-blue-700">Active</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-base font-medium text-gray-700">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Last Check-in</dt>
                        <dd class="text-foreground">{{ \Carbon\Carbon::parse($student['lastCheckIn'])->format('F d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-muted-foreground">Total Counseling Sessions</dt>
                        <dd class="text-foreground">{{ $student['counselingSessions'] }}</counselingSessions>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>