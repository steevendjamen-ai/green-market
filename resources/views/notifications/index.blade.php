@extends('layouts.admin')

@section('title', 'Campagnes Marketing')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-1">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 p-8 sticky top-8">
            <div class="w-12 h-12 bg-yellow-400 rounded-2xl flex items-center justify-center mb-6 shadow-lg rotate-3">
                <i class="fas fa-paper-plane text-white"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900 uppercase italic mb-6">Lancer une <span class="text-yellow-500">Campagne</span></h3>
            
            <form action="{{ route('notifications.send') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Type de canal</label>
                    <select name="type" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-700">
                        <option value="SMS">SMS Marketing</option>
                        <option value="Email">Email Promotionnel</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Objet</label>
                    <input type="text" name="title" placeholder="Ex: Arrivage Fraises !" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Message</label>
                    <textarea name="message" rows="4" placeholder="Votre message ici..." class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold"></textarea>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white font-black uppercase tracking-widest p-5 rounded-2xl hover:bg-yellow-500 transition-all flex items-center justify-center gap-3">
                    Diffuser à mes {{ $customerCount }} clients
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 p-8">
            <h3 class="text-lg font-black text-slate-900 uppercase italic mb-8">Journal des <span class="text-emerald-500">Diffusions</span></h3>
            
            <div class="space-y-6">
                @forelse($notifications as $notif)
                <div class="flex items-start gap-4 p-6 bg-slate-50 rounded-3xl border border-slate-100">
                    <div class="w-10 h-10 {{ $notif->type == 'SMS' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600' }} rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $notif->type == 'SMS' ? 'fa-comment-alt' : 'fa-envelope' }}"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h4 class="font-black text-slate-900 uppercase text-sm">{{ $notif->title }}</h4>
                            <span class="text-[9px] font-black text-slate-400 uppercase">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">{{ $notif->message }}</p>
                        <div class="mt-4 flex items-center gap-2">
                            <span class="bg-white px-3 py-1 rounded-full text-[9px] font-black text-emerald-600 border border-emerald-100 uppercase italic">
                                Envoyé à {{ $notif->recipients_count }} clients
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-20">
                    <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Aucune campagne lancée pour le moment</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection