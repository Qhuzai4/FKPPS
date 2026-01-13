@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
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
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Action</th>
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
                        <button
                            onclick="openNominationModal({{ $sub->submission_id }}, '{{ $sub->student->studentName }}')"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 shadow-md">
                            Approve & Nominate
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-folder-open text-slate-200 text-5xl mb-4"></i>
                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">No pending supervisee submissions found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="nominationModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-8 border border-slate-100">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-2">Nominate Examiner</h3>
            <p class="text-xs text-slate-500 mb-6 uppercase font-bold tracking-widest">Student: <span id="modalStudentName" class="text-indigo-600"></span></p>

            <form action="{{ route('lecturer.approve_nomination') }}" method="POST">
                @csrf
                <input type="hidden" name="submission_id" id="modalSubmissionId">

                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Primary Examiner</label>
                        <select name="examiner_id" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select a Lecturer</option>
                            {{-- Fixed: Changed plural $lecturers to match controller --}}
                            @foreach($lecturers as $lecturer)
                                <option value="{{ $lecturer->lecturerID }}">{{ $lecturer->lecturerName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 px-4 py-3 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600">Cancel</button>
                    <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-200">Confirm Nomination</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    /** Handles opening the modal and setting student data **/
    function openNominationModal(id, name) {
        document.getElementById('modalSubmissionId').value = id;
        document.getElementById('modalStudentName').innerText = name;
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
