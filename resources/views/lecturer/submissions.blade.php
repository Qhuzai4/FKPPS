@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Review Submissions</h1>
        <p class="text-sm text-slate-500">Approve student presentations and nominate examiners for final evaluation.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Student</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Thesis Title</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Type & Topic</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($submissions as $sub)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-800">{{ $sub->student->studentName }}</p>
                        <p class="text-[10px] text-slate-400 uppercase font-black tracking-tighter">ID: {{ $sub->submitter_id }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 italic">{{ $sub->title }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-[9px] font-black uppercase tracking-tighter">{{ $sub->submission_type }}</span>
                        <p class="text-[9px] text-slate-400 mt-1 uppercase font-bold">{{ $sub->topic_area }}</p>
                    </td>
                    <td class="px-6 py-4 text-right">
                        {{-- Passed $sub->submission_id and student name to the JS function --}}
                        <button
                            onclick="openNominationModal({{ $sub->submission_id }}, '{{ $sub->student->studentName }}')"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 shadow-md">
                            Approve & Nominate
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-slate-400 uppercase font-black text-[10px] tracking-widest">
                        No pending supervisee submissions found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="nominationModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-8 border border-slate-100 relative">
            {{-- Close Button --}}
            <button onclick="closeModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-2">Nominate Examiner</h3>
            <p class="text-xs text-slate-500 mb-6 uppercase font-bold tracking-widest">Student: <span id="modalStudentName" class="text-indigo-600"></span></p>

            <form action="{{ route('lecturer.approve_nomination') }}" method="POST">
                @csrf
                {{-- FIX: Using id="modalSubmissionId" so JS can populate it --}}
                <input type="hidden" name="submission_id" id="modalSubmissionId">

                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Select Examiners (Hold Ctrl to select multiple)</label>

                <select name="examiner_ids[]" multiple required
                        class="w-full p-3 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none mb-6"
                        style="min-height: 120px;">
                    @foreach($lecturers as $l)
                        <option value="{{ $l->lecturerID }}">
                            {{ $l->lecturerName }} ({{ $l->expertise }})
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="w-full py-3 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Submit Nominations
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    /** Handles opening the modal and setting student data **/
    function openNominationModal(id, name) {
        // Set values inside the modal elements
        document.getElementById('modalSubmissionId').value = id;
        document.getElementById('modalStudentName').innerText = name;

        // Reveal the modal
        document.getElementById('nominationModal').classList.remove('hidden');
    }

    /** Closes the modal **/
    function closeModal() {
        document.getElementById('nominationModal').classList.add('hidden');
    }

    // Close modal if user clicks outside the modal box
    window.onclick = function(event) {
        let modal = document.getElementById('nominationModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endsection
