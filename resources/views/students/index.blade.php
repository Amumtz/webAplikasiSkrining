<x-app-layout>
    {{-- Konten utama HANYA bagian tabel, karena header & sidebar sudah ada di layout --}}
    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-foreground">Student List</h2>
                <p class="text-muted-foreground mt-1">Manage and monitor student mental health records</p>
            </div>
            <div class="flex items-center gap-4">
                <button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 px-4 py-2 bg-background border text-foreground hover:bg-accent gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    Export
                </button>
                <button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 px-4 py-2 bg-primary text-primary-foreground hover:bg-primary/90 gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Add Student
                </button>
            </div>
        </div>

        <div class="bg-card rounded-xl border border-border shadow-sm">
            {{-- Ini penting: form method="GET" agar filter jalan --}}
            <form method="GET" action="{{ route('students') }}" class="p-6 border-b border-border">
                <div class="flex items-center gap-4">
                    <div class="relative flex-1 max-w-md">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input
                            name="search"
                            placeholder="Search by name, email, or ID..."
                            value="{{ request('search') }}" {{-- Tampilkan nilai filter lama --}}
                            class="w-full h-10 pl-10 bg-background border-input rounded-md text-sm"
                        />
                    </div>

                    <select name="risk_filter" class="w-[180px] h-10 bg-background border-input rounded-md text-sm">
                        <option value="all" {{ request('risk_filter') == 'all' ? 'selected' : '' }}>All Risk Levels</option>
                        <option value="low" {{ request('risk_filter') == 'low' ? 'selected' : '' }}>Low Risk</option>
                        <option value="medium" {{ request('risk_filter') == 'medium' ? 'selected' : '' }}>Medium Risk</option>
                        <option value="high" {{ request('risk_filter') == 'high' ? 'selected' : '' }}>High Risk</option>
                    </select>

                    <select name="grade_filter" class="w-[180px] h-10 bg-background border-input rounded-md text-sm">
                        <option value="all" {{ request('grade_filter') == 'all' ? 'selected' : '' }}>All Grades</option>
                        <option value="9th" {{ request('grade_filter') == '9th' ? 'selected' : '' }}>9th Grade</option>
                        <option value="10th" {{ request('grade_filter') == '10th' ? 'selected' : '' }}>10th Grade</option>
                        <option value="11th" {{ request('grade_filter') == '11th' ? 'selected' : '' }}>11th Grade</option>
                        <option value="12th" {{ request('grade_filter') == '12th' ? 'selected' : '' }}>12th Grade</option>
                    </select>
                    <button type="submit" class="h-10 px-4 py-2 bg-primary text-primary-foreground rounded-md text-sm">Filter</button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50">
                        <tr class="border-b border-border">
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Student ID</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Name</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Grade</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Contact</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Risk Level</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Last Check-in</th>
                            <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Status</th>
                            <th class="h-12 px-6 text-right align-middle font-medium text-muted-foreground">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr class="border-b border-border hover:bg-accent/50">
                                <td class="p-6 align-middle font-medium text-foreground">{{ $student['id'] }}</td>
                                <td class="p-6 align-middle text-foreground">
                                    <div class="flex items-center gap-2">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">
                                            {{ $student['name'][0] }}
                                        </div>
                                        <span>{{ $student['name'] }}</span>
                                    </div>
                                </td>
                                <td class="p-6 align-middle text-muted-foreground">{{ $student['grade'] }}</td>
                                <td class="p-6 align-middle">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex items-center gap-2 text-muted-foreground">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                            <span>{{ $student['email'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-muted-foreground">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <span>{{ $student['phone'] }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6 align-middle">
                                    {{-- Logika Badge Diterjemahkan ke Blade --}}
                                    @if ($student['riskLevel'] == 'low')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700">
                                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                            Low Risk
                                        </span>
                                    @elseif ($student['riskLevel'] == 'medium')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700">
                                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                                            Medium Risk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                                            High Risk
                                        </span>
                                    @endif
                                </td>
                                <td class="p-6 align-middle text-muted-foreground">{{ \Carbon\Carbon::parse($student['lastCheckIn'])->format('M d, Y') }}</td>
                                <td class="p-6 align-middle">
                                    @if ($student['status'] == 'active')
                                        <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">Active</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">Inactive</span>
                                    @endif
                                </td>
                                <td class="p-6 align-middle text-right">
                                    <a href="{{ route('students.show', ['id' => $student['id']]) }}" 
   class="inline-flex items-center justify-center h-8 px-3 text-xs bg-background border border-input rounded-md hover:bg-accent text-primary">
   View Details
</a>
                                </td>
                             </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-8 text-center text-muted-foreground">
                                    No students found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-border">
                <div class="flex items-center justify-between text-muted-foreground">
                    <p class="text-sm">Showing {{ $students->count() }} of {{ $totalStudents }} students</p>
                    {{-- Nanti kita ganti ini dengan Paginator Laravel --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>