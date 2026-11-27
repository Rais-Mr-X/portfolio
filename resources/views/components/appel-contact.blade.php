{{-- Appel à l'action final, commun à toutes les pages : la « prescription ». --}}
@php
    $lienWhatsapp = $profil->lienWhatsapp('Bonjour Israël, j’ai un processus à simplifier et j’aimerais en parler.');
@endphp

<section class="conteneur py-20 md:py-28">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-bleu-600 text-white" data-apparition>
        <div class="texture-circuit absolute inset-0 opacity-20" aria-hidden="true"></div>
        <div class="relative grid items-center gap-12 px-6 py-14 sm:px-12 lg:grid-cols-[1.4fr_1fr] lg:px-16 lg:py-20">
            <div>
                <p class="surtitre text-or-300">Prescription du jour</p>
                <h2 class="mt-5 text-3xl leading-[1.1] font-extrabold tracking-tight sm:text-4xl xl:text-5xl">Un processus vous fait perdre du temps&nbsp;? Parlons-en.</h2>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-bleu-100">Le premier diagnostic est le début du traitement. Un échange suffit pour comprendre votre situation et voir si une solution numérique est vraiment pertinente.</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="bouton-or">Demander un diagnostic <x-icone nom="fleche" class="size-4" /></a>
                    @if ($lienWhatsapp)
                        <a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener" class="bouton-clair"><x-icone nom="whatsapp" class="size-4" /> WhatsApp</a>
                    @endif
                </div>
            </div>
            <div class="relative hidden justify-center lg:flex" aria-hidden="true">
                <div class="relative grid size-72 place-items-center rounded-full border-2 border-dashed border-white/25">
                    <div class="grid size-52 place-items-center rounded-full bg-bleu-700 ring-8 ring-white/5">
                        <x-motif.racine class="w-44 animate-flotte" />
                    </div>
                    <span class="absolute top-6 right-8 rounded-full bg-or-300 px-3 py-1 font-mono text-[11px] font-bold text-bleu-950">1 dose / jour</span>
                </div>
            </div>
        </div>
    </div>
</section>
