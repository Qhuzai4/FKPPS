@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <span class="text-[10px] font-black uppercase text-indigo-600 tracking-widest">UMP (IPS) PV-01</span>
        <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Pre-Viva Voce Examiner’s Report</h1>
    </div>

    <form action="{{ route('examiner.store_marking') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="evaluation_id" value="{{ $evaluation->id ?? $evaluation->evaluation_id }}">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-8 py-4 border-b border-slate-200 flex justify-between items-center">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Assessment Criteria & Comments</span>
                <div class="flex gap-10 text-[10px] font-black text-slate-400 uppercase tracking-widest pr-4">
                    <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                </div>
            </div>

            <div class="p-8 space-y-10">
                @php
                    $sections = [
                        'abstract' => ['title' => '1. Abstract (PLO1)', 'desc' => 'Review abstract quality and alignment.'],
                        'intro' => ['title' => '2. Introduction', 'desc' => 'Problem statement and objectives.'],
                        'lit_review' => ['title' => '3. Literature Review', 'desc' => 'Critical analysis and gap identification.'],
                        'methodology' => ['title' => '4. Methodology (PLO6)', 'desc' => 'Materials and method justification.'],
                        'results' => ['title' => '5. Results & Discussion', 'desc' => 'Data interpretation and findings.'],
                        'conclusion' => ['title' => '6. Conclusion & Recommendation', 'desc' => 'Synthesis and future work.']
                    ];
                @endphp

                @foreach($sections as $key => $info)
                <div class="{{ !$loop->first ? 'border-t border-slate-100 pt-10' : '' }}">
                    <div class="flex justify-between items-start mb-4">
                        <div class="max-w-md">
                            <p class="text-sm font-black text-slate-800 uppercase">{{ $info['title'] }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 italic">{{ $info['desc'] }}</p>
                        </div>
                        <div class="flex gap-8">
                            @for($i = 1; $i <= 5; $i++)
                            <input type="radio" name="{{ $key }}_score" value="{{ $i }}" required
                                   class="h-4 w-4 text-indigo-600 border-slate-300 focus:ring-indigo-500 cursor-pointer">
                            @endfor
                        </div>
                    </div>
                    {{-- Per-section comment box --}}
                    <textarea name="{{ $key }}_comment" rows="2" required
                              class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs p-4 focus:ring-indigo-500 outline-none"
                              placeholder="Specific comments for {{ strtolower($info['title']) }}..."></textarea>
                </div>
                @endforeach

                <div class="border-t border-slate-100 pt-10">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Final Comprehensive Summary</label>
                    <textarea name="final_comments" rows="4" required
                              class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm p-4 focus:ring-indigo-500 outline-none"
                              placeholder="State your overall conclusion here..."></textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black uppercase tracking-widest text-[10px] shadow-lg hover:bg-indigo-500">
            Finalize PV-01 Report
        </button>
    </form>
</div>
@endsection
