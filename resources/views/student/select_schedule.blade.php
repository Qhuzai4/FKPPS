@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl shadow-sm animate-fade-in">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <div>
                <p class="text-sm font-black uppercase tracking-tight">Success!</p>
                <p class="text-xs opacity-80">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="mb-8">
        <a href="{{ route('student.schedule') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-indigo-600 transition mb-4 text-xs font-bold uppercase tracking-widest">
            <i class="fa-solid fa-arrow-left"></i> Back to Schedule
        </a>

        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Select Presentation Slot</h1>
        <p class="text-sm text-slate-500">Choose an available time slot for your defense from the faculty master list.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Date & Time</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Venue</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($availableSlots as $slot)
                <tr class="hover:bg-slate-50 transition">
                    {{-- FIXED: Restored the Type column to fix table alignment --}}
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black uppercase">
                            {{ $slot->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                        {{-- FIXED: Uses correct date and time columns --}}
                        {{ $slot->date }} at {{ $slot->time }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 italic">
                        {{-- FIXED: Uses venue as a string to match presentation_schedules --}}
                        {{ $slot->venue }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        {{-- FIXED: Pass scheduleID to match the model primary key --}}
                        <button type="button"
                                onclick="confirmBooking('{{ $slot->scheduleID }}', '{{ $slot->type }}', '{{ $slot->date }}')"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-black uppercase rounded-lg transition shadow-md">
                            Select Slot
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">No available slots found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<form id="booking-form" action="{{ route('student.select_schedule') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="scheduleID" id="selected-schedule-id">
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmBooking(id, type, date) {
    Swal.fire({
        title: 'Confirm Booking?',
        text: "You are selecting the " + type + " slot on " + date + ". This action cannot be undone easily.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, book it!',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-lg px-4 py-2 font-bold uppercase text-[10px]',
            cancelButton: 'rounded-lg px-4 py-2 font-bold uppercase text-[10px]'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('selected-schedule-id').value = id;
            document.getElementById('booking-form').submit();
        }
    })
}
</script>
@endsection
