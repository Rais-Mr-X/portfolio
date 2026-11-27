@php
    $lienWhatsapp = $profil->lienWhatsapp('Bonjour Israël, j’ai un processus à simplifier et j’aimerais en parler.');
    $sujets = $services->push('Collaboration ou opportunité')->push('Autre demande');
@endphp

<x-site.mise-en-page titre="Contact" description="Parlons de votre projet : décrivez votre activité et la difficulté à résoudre.">
    <x-entete-page surtitre="Contact" titre="Parlons de votre projet.">
        Décrivez-moi votre activité et ce qui vous fait perdre du temps. Nous verrons ensemble si une solution numérique est pertinente, et laquelle.
    </x-entete-page>

    <section class="conteneur grid gap-12 py-20 md:py-28 xl:grid-cols-[1.5fr_1fr] xl:gap-20">
        <div>
            @if (session('message_envoye'))
                <div class="mb-10 flex gap-4 rounded-3xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-100" role="status">
                    <x-motif.gingembre class="h-7 shrink-0" />
                    <div>
                        <p class="font-titre text-lg font-extrabold">Message bien reçu, merci&nbsp;!</p>
                        <p class="mt-1 leading-7">Je vous réponds au plus vite. Pour une réponse plus rapide, vous pouvez aussi m’écrire sur WhatsApp.</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.envoyer') }}" class="carte grid gap-6 p-6 sm:p-10" data-apparition>
                @csrf
                <div>
                    <p class="surtitre">Formulaire</p>
                    <h2 class="mt-4 font-titre text-2xl font-extrabold">Votre demande</h2>
                </div>

                {{-- Champ piège : invisible pour les humains, rempli par les robots. --}}
                <div class="hidden" aria-hidden="true">
                    <label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <x-formulaire.champ nom="nom" libelle="Nom complet" autocomplete="name" required />
                    <x-formulaire.champ nom="email" libelle="Adresse e-mail" type="email" autocomplete="email" required />
                    <x-formulaire.champ nom="telephone" libelle="Téléphone / WhatsApp (facultatif)" type="tel" autocomplete="tel" />
                    <x-formulaire.champ nom="organisation" libelle="Organisation (facultatif)" autocomplete="organization" />
                </div>

                <label class="grid gap-1.5">
                    <span class="text-sm font-semibold">Sujet</span>
                    <select name="sujet" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-bleu-500 focus:ring-2 focus:ring-bleu-500/20 dark:border-white/15 dark:bg-bleu-950">
                        @foreach ($sujets as $sujet)
                            <option value="{{ $sujet }}" @selected(old('sujet', request('sujet')) === $sujet || str_starts_with((string) request('sujet'), $sujet))>{{ $sujet }}</option>
                        @endforeach
                        @if (request('sujet') && ! $sujets->contains(fn ($sujet) => str_starts_with(request('sujet'), $sujet)))
                            <option value="{{ request('sujet') }}" selected>{{ request('sujet') }}</option>
                        @endif
                    </select>
                    @error('sujet')
                        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <x-formulaire.zone-texte nom="message" libelle="Votre message" :lignes="7" placeholder="Votre activité, la difficulté rencontrée, ce que vous aimeriez améliorer…" required :valeur="request('sujet') ? 'Je suis intéressé(e) par : '.request('sujet').'.' : null" />

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <p class="max-w-sm text-xs leading-5 text-slate-500">Vos informations servent uniquement à répondre à votre demande.</p>
                    <button class="bouton-principal px-6 py-3.5 text-base">Envoyer le message <x-icone nom="fleche" class="size-4" /></button>
                </div>
            </form>
        </div>

        <aside class="grid content-start gap-6">
            @if ($lienWhatsapp)
                <a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener" class="group relative overflow-hidden rounded-3xl bg-bleu-600 p-8 text-white transition hover:-translate-y-1" data-apparition>
                    <div class="texture-circuit absolute inset-0 opacity-20" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="grid size-12 place-items-center rounded-xl bg-or-300 text-bleu-950"><x-icone nom="whatsapp" class="size-6" /></span>
                        <p class="mt-6 font-titre text-2xl font-extrabold">Le plus rapide : WhatsApp</p>
                        <p class="mt-2 leading-7 text-bleu-100">Un message, une première réponse, et on avance.</p>
                        <span class="mt-6 inline-flex items-center gap-2 font-semibold text-or-300">Ouvrir la conversation <x-icone nom="fleche" class="size-4 transition group-hover:translate-x-1" /></span>
                    </div>
                </a>
            @endif

            <div class="carte grid gap-5 p-8" data-apparition>
                <a href="mailto:{{ $profil->email }}" class="flex items-center gap-4 break-all hover:text-bleu-700 dark:hover:text-or-300">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bleu-50 text-bleu-700 dark:bg-bleu-900 dark:text-or-300"><x-icone nom="mail" /></span>
                    {{ $profil->email }}
                </a>
                <p class="flex items-center gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bleu-50 text-bleu-700 dark:bg-bleu-900 dark:text-or-300"><x-icone nom="localisation" /></span>
                    {{ $profil->ville }}
                </p>
                @if ($profil->disponibilite)
                    <p class="flex items-center gap-3 rounded-xl bg-or-50 px-4 py-3 text-sm font-medium text-or-700 dark:bg-or-700/15 dark:text-or-200"><span class="led"></span>{{ $profil->disponibilite }}</p>
                @endif
                <ul class="flex flex-wrap gap-2 border-t border-slate-200 pt-5 dark:border-white/10" aria-label="Réseaux sociaux">
                    @foreach ($reseaux as $reseau)
                        <li>
                            <a href="{{ $reseau->url }}" target="_blank" rel="noopener me" class="grid size-11 place-items-center rounded-xl border border-slate-200 transition hover:-translate-y-0.5 hover:border-bleu-400 hover:text-bleu-700 dark:border-white/10 dark:hover:text-or-300" aria-label="{{ $reseau->nom }}" title="{{ $reseau->nom }}">
                                <x-icone :nom="$reseau->icone" class="size-[18px]" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="carte p-8" data-apparition>
                <p class="font-titre text-lg font-extrabold">Ce qui se passe ensuite</p>
                <ol class="mt-5 grid gap-4">
                    @foreach (['J’étudie votre message et je reviens vers vous.', 'Nous échangeons sur votre activité : c’est le diagnostic.', 'Je vous propose une approche, un périmètre et un devis.'] as $index => $etape)
                        <li class="flex gap-4"><span class="font-mono text-sm font-bold text-gingembre-600 dark:text-gingembre-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="leading-7 text-slate-600 dark:text-slate-300">{{ $etape }}</span></li>
                    @endforeach
                </ol>
            </div>
        </aside>
    </section>
</x-site.mise-en-page>
