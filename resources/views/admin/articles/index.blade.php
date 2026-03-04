@extends('layouts.admin')

@section('title', 'Manajemen Artikel')

@section('content')
<div class="space-y-8" data-aos="fade-up">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic">Katalog <span class="text-blue-600">Artikel</span></h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Publikasi Blog & Berita Edukasi</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-blue-500/30 transition-all active:scale-95 flex items-center gap-2">
            <i class="fa-solid fa-pen-nib"></i> Tulis Artikel Baru
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-xl shadow-slate-200/40 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-[10px] uppercase tracking-widest text-slate-400 font-black">
                        <th class="p-6">Thumbnail & Judul</th>
                        <th class="p-6">Kategori</th>
                        <th class="p-6">Status</th>
                        <th class="p-6">Tanggal Rilis</th>
                        <th class="p-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($articles as $article)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden shadow-sm border border-slate-200 flex-shrink-0">
                                    <img src="{{ $article->image_url }}" alt="Thumb" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 text-sm line-clamp-2 max-w-xs">{{ $article->title }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1"><i class="fa-solid fa-clock mr-1"></i> {{ $article->read_time }} Min Read</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <span class="px-3 py-1.5 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-lg border border-slate-200">
                                {{ $article->category }}
                            </span>
                        </td>
                        <td class="p-6">
                            @if($article->is_published)
                                <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-lg flex items-center gap-2 w-fit border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Published
                                </span>
                            @else
                                <span class="px-3 py-1.5 bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest rounded-lg flex items-center gap-2 w-fit border border-amber-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Draft
                                </span>
                            @endif
                        </td>
                        <td class="p-6 text-xs text-slate-500 font-bold uppercase tracking-widest">
                            {{ $article->created_at->format('d M Y') }}
                        </td>
                        <td class="p-6">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.articles.edit', $article->slug) }}" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors border border-blue-100 shadow-sm" title="Edit">
                                    <i class="fa-solid fa-pen text-sm"></i>
                                </a>
                                
                                <form action="{{ route('admin.articles.destroy', $article->slug) }}" method="POST" onsubmit="return confirmDelete(event)">
                                    @csrf @method('DELETE')
                                    <button class="w-10 h-10 rounded-xl bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors border border-red-100 shadow-sm" title="Hapus">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-slate-400 font-bold text-xs uppercase tracking-widest">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-300">
                                <i class="fa-solid fa-newspaper text-2xl"></i>
                            </div>
                            Belum ada artikel yang ditulis.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-6 border-t border-slate-100 bg-slate-50/50">
            {{ $articles->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(e) {
        e.preventDefault();
        const form = e.target;
        Swal.fire({
            title: 'Hapus Artikel?',
            text: "Artikel ini tidak dapat dikembalikan lagi!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl px-6 py-3 font-bold text-xs uppercase tracking-widest',
                cancelButton: 'rounded-xl px-6 py-3 font-bold text-xs uppercase tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        })
    }
</script>
@endpush
@endsection