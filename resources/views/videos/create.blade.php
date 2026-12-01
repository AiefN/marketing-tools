@extends('layouts.app')

@section('title', 'Buat Konsep Video Baru')

@section('content')
<div class="space-y-6" x-data="videoFormStudio()">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-200 gap-3">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs text-slate-500 hover:text-blue-600 flex items-center gap-1 mb-1">
                &larr; Kembali ke Dashboard
            </a>
            <h1 class="text-xl font-bold text-slate-900" x-text="currentStep === 1 ? 'Form Input Produk & Parameter Video' : 'Kelola Naskah per Babak & Render Video'"></h1>
            <p class="text-xs text-slate-500 mt-0.5" x-text="currentStep === 1 ? 'Tentukan parameter detail atau konsultasikan konsep visual terbaik dengan Groq AI.' : 'Edit naskah teks tiap scene sebelum di-render menjadi file video MP4.'"></p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div x-show="lastSavedTime" x-cloak class="inline-flex items-center gap-1.5 text-xs text-slate-500 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-full transition">
                <span class="w-2 h-2 rounded-full" :class="isSaving ? 'bg-amber-500 animate-ping' : 'bg-emerald-500'"></span>
                <span x-show="isSaving" class="text-amber-700 font-medium">Menyimpan draft...</span>
                <span x-show="!isSaving">
                    Draft tersimpan: <span class="font-mono text-slate-700 font-semibold" x-text="lastSavedTime"></span>
                </span>
                <button type="button" @click="clearDraft()" title="Reset dan hapus draft" class="ml-1 text-slate-400 hover:text-red-600 font-bold text-xs">&times;</button>
            </div>

            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Groq AI Connected
            </span>
            <button type="button" @click="showKeyModal = !showKeyModal" class="text-xs text-slate-500 hover:text-slate-800 underline">
                Atur API Key
            </button>
        </div>
    </div>

    <div class="bg-white border border-slate-200/90 rounded-2xl p-2.5 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <button type="button" @click="currentStep = 1" 
                    :class="currentStep === 1 ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold shadow-xs shadow-blue-500/20 ring-1 ring-blue-500/50' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200/90 font-medium'" 
                    class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl transition flex items-center justify-center sm:justify-start gap-2.5 text-xs">
                <span class="w-5 h-5 rounded-lg flex items-center justify-center text-[10px] font-bold"
                      :class="currentStep === 1 ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">1</span>
                <span>Langkah 1: Parameter dan Desain</span>
            </button>

            <span class="text-slate-300 font-bold hidden sm:inline">&rarr;</span>

            <button type="button" @click="proceedToScenes()" 
                    :class="currentStep === 2 ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold shadow-xs shadow-blue-500/20 ring-1 ring-blue-500/50' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200/90 font-medium'" 
                    class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl transition flex items-center justify-center sm:justify-start gap-2.5 text-xs">
                <span class="w-5 h-5 rounded-lg flex items-center justify-center text-[10px] font-bold"
                      :class="currentStep === 2 ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">2</span>
                <span>Langkah 2: Naskah Babak dan Render</span>
            </button>
        </div>

        <div class="text-[11px] text-slate-400 font-medium px-3 hidden lg:block">
            <span x-text="currentStep === 1 ? 'Mengatur format dasar, warna aksen, dan foto produk' : 'Pratinjau naskah babak siap di-render ke video MP4'"></span>
        </div>
    </div>

    <div x-show="showKeyModal" x-cloak class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-xs space-y-2 text-amber-900">
        <div class="flex items-center justify-between font-semibold">
            <span>Pengaturan Groq API Key</span>
            <button type="button" @click="showKeyModal = false" class="text-amber-700 hover:text-amber-950">&times; Tutup</button>
        </div>
        <p class="text-[11px] text-amber-700 leading-relaxed">
            Jika belum disetel di file <code>.env</code> pada variabel <code>GROQ_API_KEY</code>, Anda bisa menempelkan API Key Groq Anda di sini. Key akan tersimpan secara lokal di browser Anda.
        </p>
        <div class="flex gap-2 pt-1">
            <div class="relative flex-1">
                <input :type="showKeyText ? 'text' : 'password'" x-model="apiKey" placeholder="gsk_xxxxxxxxxxxxxxxxxxxxxxxx" 
                       class="w-full border border-amber-300 rounded px-2.5 py-1.5 text-xs bg-white text-slate-800 pr-16 focus:outline-none focus:ring-1 focus:ring-amber-500">
                <button type="button" @click="showKeyText = !showKeyText" 
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-[11px] text-amber-800 hover:text-amber-950 font-semibold px-1 py-0.5 rounded bg-amber-100 hover:bg-amber-200 transition">
                    <span x-text="showKeyText ? 'Sembunyi' : 'Lihat Key'"></span>
                </button>
            </div>
            <button type="button" @click="saveApiKey()" class="bg-amber-700 hover:bg-amber-800 text-white px-3 py-1.5 rounded font-medium transition shrink-0">
                Simpan Key
            </button>
        </div>
    </div>

    <div x-show="currentStep === 1" class="space-y-6">

        <div class="bg-gradient-to-br from-indigo-50/70 via-blue-50/30 to-slate-50/20 border border-indigo-100/90 rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-indigo-500/20">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Konsultasi Desain & Warna ke Groq AI</h2>
                        <p class="text-[11px] text-slate-500">Minta AI menganalisis produk Anda dan merekomendasikan palet warna, tipografi, template, dan struktur scene terbaik.</p>
                    </div>
                </div>
                <span class="text-[10px] text-blue-700 bg-blue-100/60 font-semibold px-2 py-0.5 rounded border border-blue-200 self-start sm:self-auto">
                    Dynamic Model
                </span>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-700">
                    Pertanyaan atau Arahan Desain Spesifik untuk Groq:
                </label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" x-model="groqCustomQuestion" 
                           placeholder="Contoh: design vidio promosi warung rawon / Rekomendasikan template & warna elegan..." 
                           class="flex-1 border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    
                    <button type="button" @click="askGroqDesign()" :disabled="isLoadingGroq" 
                            class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 disabled:opacity-50 text-white text-xs font-bold rounded-xl transition-all shadow-sm shadow-blue-500/20 flex items-center justify-center gap-2 shrink-0 active:scale-[0.99]">
                        <span x-show="!isLoadingGroq" class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Tanyakan Desain Terbaik
                        </span>
                        <span x-show="isLoadingGroq" class="flex items-center gap-1.5">
                            <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            Groq Sedang Menganalisis...
                        </span>
                    </button>
                </div>
                <p class="text-[11px] text-slate-400">
                    *Tips: Isi minimal <strong>Nama Produk</strong> dan <strong>Deskripsi</strong> di bawah agar analisis Groq semakin akurat.
                </p>
            </div>

            <template x-if="groqResult !== null">
                <div class="pt-4 border-t border-blue-200/80 space-y-4">
                
                <div x-show="groqStatusMessage" class="p-2.5 rounded bg-blue-100/70 text-blue-900 text-xs flex items-center justify-between">
                    <span x-text="groqStatusMessage"></span>
                    <span class="text-[10px] text-blue-600 font-medium">Respon Aktif</span>
                </div>

                <div class="bg-white border border-blue-200 rounded-lg p-4 space-y-4 shadow-xs">
                    
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-blue-600 mb-1">Rekomendasi Konsep Visual:</div>
                        <p class="text-xs text-slate-800 font-medium leading-relaxed" x-text="groqResult.summary"></p>
                    </div>

                    <div class="space-y-2">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-700">Palet Warna yang Disarankan:</div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="p-3 rounded-md border border-slate-200 flex items-center gap-3 bg-slate-50">
                                <div class="w-8 h-8 rounded border border-slate-300 shadow-xs shrink-0" 
                                     :style="'background-color: ' + groqResult.color_palette.background_color"></div>
                                <div>
                                    <div class="text-[10px] font-medium text-slate-500">Warna Background</div>
                                    <div class="text-xs font-mono font-bold text-slate-900" x-text="groqResult.color_palette.background_color"></div>
                                </div>
                            </div>

                            <div class="p-3 rounded-md border border-slate-200 flex items-center gap-3 bg-slate-50">
                                <div class="w-8 h-8 rounded border border-slate-300 shadow-xs shrink-0" 
                                     :style="'background-color: ' + groqResult.color_palette.accent_color"></div>
                                <div>
                                    <div class="text-[10px] font-medium text-slate-500">Warna Aksen / Badge</div>
                                    <div class="text-xs font-mono font-bold text-slate-900" x-text="groqResult.color_palette.accent_color"></div>
                                </div>
                            </div>

                            <div class="p-3 rounded-md border border-slate-200 flex items-center gap-3 bg-slate-50">
                                <div class="w-8 h-8 rounded border border-slate-300 shadow-xs shrink-0" 
                                     :style="'background-color: ' + groqResult.color_palette.font_color"></div>
                                <div>
                                    <div class="text-[10px] font-medium text-slate-500">Warna Font / Teks</div>
                                    <div class="text-xs font-mono font-bold text-slate-900" x-text="groqResult.color_palette.font_color"></div>
                                </div>
                            </div>
                        </div>

                        <div class="text-xs text-slate-600 bg-slate-50 p-3 rounded-md border border-slate-200/80 leading-relaxed">
                            <strong class="text-slate-800">Psikologi Warna:</strong> <span x-text="groqResult.color_palette.reasoning"></span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-700">Rekomendasi Format & Scene:</div>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                            <div class="p-2.5 rounded bg-slate-50 border border-slate-200">
                                <div class="text-[10px] text-slate-400">Template Video</div>
                                <div class="font-bold text-slate-800 capitalize" x-text="formatTemplateName(groqResult.format_recommendation.template_style)"></div>
                            </div>
                            <div class="p-2.5 rounded bg-slate-50 border border-slate-200">
                                <div class="text-[10px] text-slate-400">Jumlah Scene</div>
                                <div class="font-bold text-blue-600" x-text="groqResult.format_recommendation.scene_count + ' Scene'"></div>
                            </div>
                            <div class="p-2.5 rounded bg-slate-50 border border-slate-200">
                                <div class="text-[10px] text-slate-400">Gaya Tipografi</div>
                                <div class="font-bold text-slate-800 capitalize" x-text="groqResult.format_recommendation.font_family"></div>
                            </div>
                            <div class="p-2.5 rounded bg-slate-50 border border-slate-200">
                                <div class="text-[10px] text-slate-400">Suasana Musik</div>
                                <div class="font-bold text-slate-800 capitalize" x-text="groqResult.format_recommendation.music_vibe"></div>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500" x-text="groqResult.format_recommendation.format_reasoning"></p>
                    </div>

                    <div x-show="groqResult.creative_hook" class="p-3 rounded-md bg-blue-50/50 border border-blue-100 text-xs space-y-1">
                        <div>
                            <strong class="text-blue-900">Saran Hook Pembuka 3 Detik Pertama:</strong>
                            <span class="text-slate-700 italic" x-text="'“' + groqResult.creative_hook.hook_text + '”'"></span>
                        </div>
                        <div>
                            <strong class="text-blue-900">Saran CTA Penutup:</strong>
                            <span class="text-slate-700 italic" x-text="'“' + groqResult.creative_hook.call_to_action + '”'"></span>
                        </div>
                    </div>

                    <div x-show="groqResult.suno_music" class="p-3.5 rounded-lg bg-purple-50/80 border border-purple-200 text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 font-bold text-purple-900">
                                <span class="text-sm"></span>
                                <span>Rekomendasi Prompt Musik Suno.ai:</span>
                                <span class="bg-purple-200 text-purple-900 text-[10px] px-2 py-0.5 rounded font-medium" x-text="groqResult.suno_music?.style_title || 'Jingle Promosi'"></span>
                            </div>
                            <button type="button" @click="navigator.clipboard.writeText(groqResult.suno_music.prompt); alert('Prompt musik Suno.ai berhasil disalin ke clipboard! Buka suno.com untuk generate lagunya.')"
                                    class="text-[10px] bg-purple-700 hover:bg-purple-800 text-white font-semibold px-2.5 py-1 rounded transition shadow-xs flex items-center gap-1">
                                Salin Prompt Suno
                            </button>
                        </div>
                        <p class="text-[11px] font-mono bg-white p-2.5 rounded border border-purple-200 text-slate-800 select-all leading-relaxed" x-text="groqResult.suno_music?.prompt"></p>
                        <p class="text-[11px] text-purple-700 leading-normal" x-text="groqResult.suno_music?.reasoning"></p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">Suka dengan saran desain ini? Terapkan langsung ke formulir di bawah dengan 1 klik.</span>
                        <button type="button" @click="applyGroqDesign()" 
                                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-md transition shadow-sm flex items-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Terapkan Desain Ini ke Formulir
                        </button>
                    </div>

                </div>
            </div>
            </template>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <div class="lg:col-span-7 space-y-6">
                
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-slate-900">1. Informasi Produk & Promosi</h2>
                        <p class="text-[11px] text-slate-400">Jelaskan penawaran produk yang akan diiklankan dalam video.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Produk / Brand <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="product_name" x-model="form.productName" placeholder="Contoh: Warung Rawon Bu Tris / Sepatu Sneakers Putih" 
                               class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Deskripsi & Keunggulan Produk <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" rows="3" x-model="form.description" placeholder="Jelaskan keunggulan utama produk/jasa Anda (misal: Kuah hitam pekat gurih, daging sapi empuk melimpah, resep turun temurun)..."
                                  class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Harga / Penawaran Promo
                                </label>
                                <button type="button" @click="form.pricePromo = '100% GRATIS!'" 
                                        :class="form.pricePromo === '100% GRATIS!' ? 'bg-emerald-600 text-white font-bold' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-300'" 
                                        class="text-[10px] px-2 py-0.5 rounded transition shadow-2xs flex items-center gap-1">
                                    <span></span>
                                    <span>Opsi Gratis</span>
                                </button>
                            </div>
                            <div class="relative">
                                <input type="text" name="price_promo" x-model="form.pricePromo" 
                                       placeholder="Contoh: 100% GRATIS! / Mulai Rp 25.000 / Beli 1 Gratis 1" 
                                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                <button type="button" x-show="form.pricePromo" @click="form.pricePromo = ''" 
                                        class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold px-1" title="Kosongkan">
                                    &times;
                                </button>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[10px] text-slate-500">
                                <span class="text-slate-400">Pilihan cepat:</span>
                                <button type="button" @click="form.pricePromo = '100% GRATIS!'" class="text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-1.5 py-0.5 rounded border border-emerald-200 font-semibold">100% Gratis</button>
                                <button type="button" @click="form.pricePromo = 'Gratis Ongkir Seluruh Indonesia'" class="text-blue-700 bg-blue-50 hover:bg-blue-100 px-1.5 py-0.5 rounded border border-blue-200">Gratis Ongkir</button>
                                <button type="button" @click="form.pricePromo = 'Gratis Konsultasi / Trial'" class="text-purple-700 bg-purple-50 hover:bg-purple-100 px-1.5 py-0.5 rounded border border-purple-200">Gratis Trial</button>
                                <button type="button" @click="form.pricePromo = 'Beli 1 Gratis 1'" class="text-amber-700 bg-amber-50 hover:bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Beli 1 Gratis 1</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Target Audiens
                            </label>
                            <input type="text" name="target_audience" x-model="form.targetAudience" placeholder="Contoh: Pecinta Kuliner Tradisional, Keluarga, Karyawan" 
                                   class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-slate-900">2. Format & Struktur Alur Video</h2>
                        <p class="text-[11px] text-slate-400">Atur berapa banyak babak dan durasi video promosi.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5 flex items-center justify-between">
                            <span>Jumlah Babak Video</span>
                            <span class="text-[11px] font-normal text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">Kustomisasi Alur</span>
                        </label>
                        <select name="scene_count" x-model="form.sceneCount" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="3">3 Scene: [Hook Pembuka &rarr; Solusi Produk &rarr; Call-To-Action]</option>
                            <option value="4">4 Scene: [Hook Pembuka &rarr; Masalah Audiens &rarr; Solusi Produk &rarr; Call-To-Action]</option>
                            <option value="5">5 Scene: [Hook Pembuka &rarr; 3 Poin Keunggulan &rarr; Promo & Harga &rarr; Call-To-Action]</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1" x-text="getSceneDescription()"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi Video</label>
                            <select name="duration" x-model="form.duration" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                <option value="10">10 Detik - Singkat dan Padat</option>
                                <option value="15">15 Detik - Standar Reels dan TikTok</option>
                                <option value="20">20 Detik - Penjelasan Produk Lengkap</option>
                                <option value="30">30 Detik - Narasi Lengkap</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Rasio Video</label>
                            <select name="aspect_ratio" x-model="form.aspectRatio" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                <option value="9:16">9:16 - TikTok Reels dan Shorts</option>
                                <option value="1:1">1:1 - Instagram Feed Persegi</option>
                                <option value="16:9">16:9 - YouTube Landscape</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Gaya Bahasa Iklan</label>
                            <select name="language_style" x-model="form.languageStyle" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                <option value="profesional">Profesional & Meyakinkan</option>
                                <option value="santai">Santai / Casual</option>
                                <option value="heboh">Heboh & Hard Selling</option>
                                <option value="storytelling">Storytelling & Edukatif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gaya Template Video Remotion</label>
                        <select name="template_style" x-model="form.templateStyle" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="shopee">Shopee Flash Sale - Animasi Dinamis</option>
                            <option value="bold_kinetic">Bold Kinetic - Tipografi Cepat dan Modern</option>
                            <option value="minimalist">Minimalist Product Showcase - Elegan dan Bersih</option>
                            <option value="corporate">Corporate Lower-Third - Presentasi Formal</option>
                        </select>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilihan Cepat Platform & Bentuk Video:</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <button type="button" @click="selectTemplatePlatform('shopee', '9:16', '#EE4D2D')"
                                    :class="form.templateStyle === 'shopee' && form.aspectRatio === '9:16' ? 'ring-2 ring-orange-500 bg-orange-50 text-orange-950 font-bold border-orange-300' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                    class="p-2 rounded-lg border text-left transition flex flex-col gap-0.5 shadow-2xs">
                                <span class="text-xs font-bold flex items-center gap-1">Shopee</span>
                                <span class="text-[10px] text-slate-500 font-mono">Vertikal 9:16</span>
                                <span class="text-[9px] text-orange-600 font-medium">Flash Sale</span>
                            </button>

                            <button type="button" @click="selectTemplatePlatform('minimalist', '1:1', '#E1306C')"
                                    :class="form.templateStyle === 'minimalist' && form.aspectRatio === '1:1' ? 'ring-2 ring-pink-500 bg-pink-50 text-pink-950 font-bold border-pink-300' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                    class="p-2 rounded-lg border text-left transition flex flex-col gap-0.5 shadow-2xs">
                                <span class="text-xs font-bold flex items-center gap-1">Instagram</span>
                                <span class="text-[10px] text-slate-500 font-mono">Kotak 1:1</span>
                                <span class="text-[9px] text-pink-600 font-medium">Feed Estetik</span>
                            </button>

                            <button type="button" @click="selectTemplatePlatform('corporate', '16:9', '#FF0000')"
                                    :class="form.templateStyle === 'corporate' && form.aspectRatio === '16:9' ? 'ring-2 ring-red-500 bg-red-50 text-red-950 font-bold border-red-300' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                    class="p-2 rounded-lg border text-left transition flex flex-col gap-0.5 shadow-2xs">
                                <span class="text-xs font-bold flex items-center gap-1">YouTube</span>
                                <span class="text-[10px] text-slate-500 font-mono">Landscape 16:9</span>
                                <span class="text-[9px] text-red-600 font-medium">Widescreen</span>
                            </button>

                            <button type="button" @click="selectTemplatePlatform('bold_kinetic', '9:16', '#FF3366')"
                                    :class="form.templateStyle === 'bold_kinetic' && form.aspectRatio === '9:16' ? 'ring-2 ring-gray-900 bg-slate-100 text-gray-950 font-bold border-gray-400' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                    class="p-2 rounded-lg border text-left transition flex flex-col gap-0.5 shadow-2xs">
                                <span class="text-xs font-bold flex items-center gap-1">TikTok</span>
                                <span class="text-[10px] text-slate-500 font-mono">Vertikal 9:16</span>
                                <span class="text-[9px] text-purple-600 font-medium">Kinetic Bold</span>
                            </button>
                        </div>
                    </div>

                </div>

            </div>

            <div class="lg:col-span-5 space-y-6">

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-3 gap-2">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">3. Kustomisasi Desain & Audio</h2>
                            <p class="text-[11px] text-slate-400">Atur palet warna, tipografi, suara, dan format teks video.</p>
                        </div>
                        <div class="flex p-0.5 bg-slate-100/90 rounded-xl border border-slate-200/80 text-[11px] font-semibold self-start sm:self-auto">
                            <button type="button" @click="activeDesignTab = 'colors'" 
                                    :class="activeDesignTab === 'colors' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                    class="px-2.5 py-1 rounded-lg transition">Warna & Font</button>
                            <button type="button" @click="activeDesignTab = 'audio'" 
                                    :class="activeDesignTab === 'audio' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                    class="px-2.5 py-1 rounded-lg transition">Musik & Efek</button>
                            <button type="button" @click="activeDesignTab = 'text'" 
                                    :class="activeDesignTab === 'text' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                    class="px-2.5 py-1 rounded-lg transition">Format Teks</button>
                        </div>
                    </div>

                    <!-- TAB 1: Warna & Font -->
                    <div x-show="activeDesignTab === 'colors'" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warna Aksen</label>
                                <div class="flex items-center gap-2 border border-slate-300 rounded-md p-1.5 bg-slate-50">
                                    <input type="color" x-model="form.accentColor" class="w-7 h-7 rounded border-0 cursor-pointer p-0 bg-transparent">
                                    <span class="text-xs font-mono font-medium text-slate-700" x-text="form.accentColor"></span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warna Background</label>
                                <div class="flex items-center gap-2 border border-slate-300 rounded-md p-1.5 bg-slate-50">
                                    <input type="color" x-model="form.backgroundColor" class="w-7 h-7 rounded border-0 cursor-pointer p-0 bg-transparent">
                                    <span class="text-xs font-mono font-medium text-slate-700" x-text="form.backgroundColor"></span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Warna Font</label>
                                <div class="flex items-center gap-2 border border-slate-300 rounded-md p-1.5 bg-slate-50">
                                    <input type="color" x-model="form.fontColor" class="w-7 h-7 rounded border-0 cursor-pointer p-0 bg-transparent">
                                    <span class="text-xs font-mono font-medium text-slate-700" x-text="form.fontColor"></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between text-xs transition duration-300"
                             :style="'background-color: ' + form.backgroundColor + '; color: ' + form.fontColor + ';'">
                            <span class="font-medium">Contoh Teks Preview</span>
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold text-white shadow-sm"
                                  :style="'background-color: ' + form.accentColor + ';'">
                                Badge Aksen
                            </span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Gaya Tipografi</label>
                            <select name="font_family" x-model="form.fontFamily" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="sans">Modern Sans-Serif Bersih</option>
                                <option value="impact">Bold Heavy Tebal dan Kuat</option>
                                <option value="serif">Elegant Serif Mewah dan Premium</option>
                            </select>
                        </div>
                    </div>

                    <!-- TAB 2: Musik & Efek -->
                    <div x-show="activeDesignTab === 'audio'" x-cloak class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 flex items-center justify-between">
                                <span>Backsound / Musik Latar</span>
                                <span class="text-[10px] text-purple-700 bg-purple-50 px-2 py-0.5 rounded font-bold border border-purple-200">Suno AI Sound</span>
                            </label>
                            <select name="music_vibe" x-model="form.musicVibe" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="upbeat">Suno AI: Upbeat Commercial Ceria</option>
                                <option value="chill">Suno AI: Chill Acoustic Santai</option>
                                <option value="corporate">Suno AI: Modern Inspiration Elegan</option>
                                <option value="custom">Tempel Link Audio Suno AI Sendiri</option>
                                <option value="none">Tanpa Musik Hening</option>
                            </select>
                        </div>

                        <div x-show="form.musicVibe === 'custom'" class="p-3 bg-purple-50/70 border border-purple-200 rounded-xl space-y-1.5">
                            <label class="block text-[11px] font-semibold text-purple-900">
                                Link URL Audio / MP3 dari Suno AI:
                            </label>
                            <input type="url" x-model="form.customAudioUrl" placeholder="https://cdn1.suno.ai/... atau URL file mp3" 
                                   class="w-full border border-purple-300 rounded-md px-2.5 py-1.5 text-xs bg-white text-slate-800 focus:outline-none focus:ring-1 focus:ring-purple-500">
                            <p class="text-[10px] text-purple-700">
                                *Tips: Generate musik di suno.com lalu tempel tautan audio MP3-nya di sini.
                            </p>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1.5">
                                Efek Transisi Adegan:
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                <button type="button" @click="form.transitionEffect = 'slide'"
                                        :class="(form.transitionEffect || 'slide') === 'slide' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">Slide Geser</button>
                                <button type="button" @click="form.transitionEffect = 'fade'"
                                        :class="form.transitionEffect === 'fade' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">Fade Pudar</button>
                                <button type="button" @click="form.transitionEffect = 'wipe'"
                                        :class="form.transitionEffect === 'wipe' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">Wipe Sapu</button>
                                <button type="button" @click="form.transitionEffect = 'flip'"
                                        :class="form.transitionEffect === 'flip' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">Flip Balik</button>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: Format Teks -->
                    <div x-show="activeDesignTab === 'text'" x-cloak class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1.5">Posisi Teks di Layar:</label>
                            <div class="grid grid-cols-3 gap-1.5">
                                <button type="button" @click="form.textPosition = 'top'"
                                        :class="form.textPosition === 'top' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">
                                    Teks di Atas
                                </button>
                                <button type="button" @click="form.textPosition = 'middle'"
                                        :class="form.textPosition === 'middle' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">
                                    Teks di Tengah
                                </button>
                                <button type="button" @click="form.textPosition = 'bottom'"
                                        :class="form.textPosition === 'bottom' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                        class="py-2 px-2 rounded-xl text-center text-xs transition">
                                    Teks di Bawah
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Perataan Teks:</label>
                                <div class="grid grid-cols-3 gap-1">
                                    <button type="button" @click="form.textAlign = 'left'"
                                            :class="form.textAlign === 'left' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Kiri</button>
                                    <button type="button" @click="form.textAlign = 'center'"
                                            :class="form.textAlign === 'center' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Tengah</button>
                                    <button type="button" @click="form.textAlign = 'right'"
                                            :class="form.textAlign === 'right' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Kanan</button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Ukuran Huruf:</label>
                                <div class="grid grid-cols-3 gap-1">
                                    <button type="button" @click="form.textSize = 'small'"
                                            :class="form.textSize === 'small' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Kecil</button>
                                    <button type="button" @click="form.textSize = 'medium'"
                                            :class="form.textSize === 'medium' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Sedang</button>
                                    <button type="button" @click="form.textSize = 'large'"
                                            :class="form.textSize === 'large' ? 'bg-blue-600 text-white font-bold ring-2 ring-blue-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                                            class="py-1.5 rounded-lg text-center text-xs transition">Besar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">4. Foto Produk dan Logo Opsional</h2>
                            <p class="text-[11px] text-slate-400">Unggah foto produk untuk dimasukkan ke dalam animasi scene video.</p>
                        </div>
                        <span class="text-[11px] text-slate-500" x-text="uploadedImages.length + ' / 6 Foto'"></span>
                    </div>

                    <div>
                        <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-lg cursor-pointer bg-slate-50 hover:bg-blue-50/30 transition p-3 text-center">
                            <svg class="w-7 h-7 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-xs font-semibold text-slate-700">Pilih Foto atau Tarik ke Sini</span>
                            <span class="text-[11px] text-slate-400 mt-0.5">PNG atau JPG, maks 4MB per gambar - Maksimal 6 foto</span>
                            <input type="file" multiple accept="image/*" @change="handleFileUpload($event)" class="hidden">
                        </label>
                    </div>

                    <div class="space-y-3" x-show="uploadedImages.length > 0">
                        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100">
                            <div>
                                <span class="font-bold text-slate-800">Urutan Foto per Babak Video:</span>
                                <p class="text-[10px] text-slate-400">Otomatis urut dari kiri ke kanan. Foto 1 adalah Babak 1.</p>
                            </div>
                            <button type="button" @click="reverseImages()" 
                                    class="inline-flex items-center gap-1 text-[11px] text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-2 py-1 rounded-md font-medium transition shadow-2xs">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                <span>Balik Urutan Kanan ke Kiri</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            <template x-for="(img, index) in uploadedImages" :key="index">
                                <div class="relative group rounded-lg border border-slate-200 bg-white shadow-xs overflow-hidden flex flex-col">
                                    <div class="px-2 py-1 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                        <span class="text-[10px] font-bold text-blue-700 bg-blue-100/80 px-1.5 py-0.5 rounded" 
                                              x-text="'Babak ' + (index + 1) + (index === 0 ? ' - Hook' : index === 3 ? ' - Call to Action' : '')"></span>
                                        <button type="button" @click="removeImage(index)" title="Hapus foto" 
                                                class="text-slate-400 hover:text-red-600 font-bold text-xs leading-none">&times;</button>
                                    </div>
                                    <div class="aspect-square bg-slate-100 overflow-hidden relative">
                                        <img :src="img.url" class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-1.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                        <button type="button" @click="moveImage(index, -1)" :disabled="index === 0" 
                                                :class="index === 0 ? 'opacity-30 cursor-not-allowed text-slate-400' : 'text-slate-700 hover:bg-slate-200 bg-white border border-slate-200'"
                                                class="px-2 py-0.5 rounded font-semibold transition flex items-center gap-0.5">
                                            &larr; Kiri
                                        </button>
                                        <span class="font-mono text-slate-400 text-[10px]" x-text="'#' + (index + 1)"></span>
                                        <button type="button" @click="moveImage(index, 1)" :disabled="index === uploadedImages.length - 1" 
                                                :class="index === uploadedImages.length - 1 ? 'opacity-30 cursor-not-allowed text-slate-400' : 'text-slate-700 hover:bg-slate-200 bg-white border border-slate-200'"
                                                class="px-2 py-0.5 rounded font-semibold transition flex items-center gap-0.5">
                                            Kanan &rarr;
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="p-2 rounded bg-amber-50/70 border border-amber-200/80 text-[11px] text-amber-800 flex items-start gap-1.5">
                            <span class="font-bold">Tips:</span>
                            <span>Jika Anda memilih foto dari kanan ke kiri di folder komputer Anda, gunakan tombol <strong>Balik Urutan</strong> atau tombol <strong>Kiri/Kanan</strong> untuk menyesuaikan babak video.</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto justify-between sm:justify-start">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-slate-300 rounded-md text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="button" @click="clearDraft()" x-show="lastSavedTime" x-cloak class="px-3 py-2 text-xs text-red-600 hover:text-red-800 hover:underline">
                    Hapus Draft & Reset
                </button>
            </div>
            
            <button type="button" @click="proceedToScenes()" :disabled="isLoadingScenes" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white rounded-md text-xs font-semibold transition shadow-sm flex items-center justify-center gap-2">
                <span x-show="!isLoadingScenes">Lanjutkan ke Naskah per Babak &rarr;</span>
                <span x-show="isLoadingScenes" class="flex items-center gap-1.5">
                    <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    Groq Menyusun Naskah Tiap Scene...
                </span>
            </button>
        </div>

    </div>

    <div x-show="currentStep === 2" x-cloak class="space-y-6">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <div class="lg:col-span-7 space-y-5">

                <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900" x-text="form.productName || 'Naskah Video Promosi'"></h2>
                            <p class="text-xs text-slate-500 mt-0.5">Edit teks naskah hasil Groq AI tiap babak sebelum di-render menjadi video MP4.</p>
                        </div>
                        <button type="button" @click="regenerateSceneScript()" :disabled="isLoadingScenes" 
                                class="px-3.5 py-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-300 text-slate-700 text-xs font-medium rounded-md transition shadow-2xs flex items-center gap-1.5 self-start sm:self-auto">
                            <span></span>
                            <span x-show="!isLoadingScenes">Buat Ulang Naskah AI</span>
                            <span x-show="isLoadingScenes">Membuat Ulang...</span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                        <span class="bg-slate-100 px-2 py-0.5 rounded border border-slate-200" x-text="form.duration + ' Detik'"></span>
                        <span class="bg-slate-100 px-2 py-0.5 rounded border border-slate-200 font-mono" x-text="form.aspectRatio"></span>
                        <span class="bg-slate-100 px-2 py-0.5 rounded border border-slate-200 capitalize" x-text="formatTemplateName(form.templateStyle)"></span>
                        <span class="bg-blue-50 text-blue-700 font-bold px-2 py-0.5 rounded border border-blue-200" x-text="scenes.length + ' Scene'"></span>
                        <span class="bg-purple-50 text-purple-700 font-medium px-2 py-0.5 rounded border border-purple-200">Suno AI Audio</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <template x-for="(scene, index) in scenes" :key="index">
                        <div :id="'scene-card-' + index"
                             @click="selectScene(index)"
                             class="border rounded-2xl p-5 space-y-3.5 transition-all duration-300 cursor-pointer"
                             :class="activePreviewSceneIndex === index ? 'border-blue-500/90 ring-4 ring-blue-500/10 shadow-md border-l-4 border-l-blue-600 bg-white' : 'border-slate-200/80 hover:border-slate-300 hover:shadow-xs bg-white'">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-md text-white font-bold flex items-center justify-center text-xs transition-colors"
                                          :class="activePreviewSceneIndex === index ? 'bg-gradient-to-tr from-blue-600 to-indigo-600 ring-2 ring-blue-300 shadow-2xs' : 'bg-slate-700'"
                                          x-text="scene.scene_number"></span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-900" x-text="'SCENE ' + scene.scene_number + ': ' + scene.title"></span>
                                    <template x-if="activePreviewSceneIndex === index">
                                        <span class="text-[9px] font-bold uppercase bg-blue-600 text-white px-2 py-0.5 rounded-full tracking-wider animate-pulse">
                                            Aktif di Pratinjau
                                        </span>
                                    </template>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded" x-text="scene.time_range"></span>
                                    <button type="button" 
                                            @click.stop="rewriteSingleScene(index)" 
                                            :disabled="rewritingSceneIndex !== null"
                                            class="text-[11px] px-2.5 py-1 rounded-md font-bold transition flex items-center gap-1 border shadow-2xs"
                                            :class="rewritingSceneIndex === index ? 'bg-amber-100 text-amber-800 border-amber-300 animate-pulse cursor-wait' : 'bg-indigo-50 text-indigo-700 border-indigo-200 hover:bg-indigo-100 hover:text-indigo-900'">
                                        <span x-text="rewritingSceneIndex === index ? 'Menulis Ulang...' : 'Tulis Ulang AI'"></span>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 p-2.5 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="w-12 h-12 rounded-md bg-slate-200 overflow-hidden shrink-0 flex items-center justify-center border border-slate-300 shadow-2xs">
                                    <template x-if="uploadedImages[index]">
                                        <img :src="uploadedImages[index].url" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!uploadedImages[index] && uploadedImages.length > 0">
                                        <img :src="uploadedImages[index % uploadedImages.length].url" class="w-full h-full object-cover opacity-60">
                                    </template>
                                    <template x-if="uploadedImages.length === 0">
                                        <span class="text-[11px] text-slate-400 font-bold">Foto</span>
                                    </template>
                                </div>
                                <div class="text-[11px] leading-tight flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-slate-800" x-text="uploadedImages[index] ? 'Visual Babak ' + (index + 1) + ': ' + uploadedImages[index].name : (uploadedImages.length > 0 ? 'Menggunakan Foto Bersiklus' : 'Visual Default Produk')"></span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded font-mono font-semibold" 
                                              :class="uploadedImages[index] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                                              x-text="uploadedImages[index] ? 'Foto #' + (index + 1) : 'Foto Standar'"></span>
                                    </div>
                                    <p class="text-[10px] text-slate-500 mt-0.5">
                                        Akan ditampilkan dengan efek animasi sesuai template <strong class="capitalize" x-text="formatTemplateName(form.templateStyle)"></strong> di Remotion.
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                    Headline Teks Utama - Muncul Menonjol di Video:
                                </label>
                                <input type="text" x-model="scene.headline" @focus="selectScene(index)" @input="selectScene(index)"
                                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs font-medium text-slate-900 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                    Deskripsi / Subteks Penjelas:
                                </label>
                                <textarea rows="2" x-model="scene.description" @focus="selectScene(index)" @input="selectScene(index)"
                                          class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                    Label Badge / Tagline Scene:
                                </label>
                                <input type="text" x-model="scene.badge" @focus="selectScene(index)" @input="selectScene(index)"
                                       class="w-full border border-slate-300 rounded-md px-3 py-1.5 text-xs text-slate-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 font-medium">Posisi Teks Babak Ini:</span>
                                <div class="flex items-center gap-1">
                                    <button type="button" @click="scene.text_position = 'top'; activePreviewSceneIndex = index"
                                            :class="(scene.text_position || form.textPosition) === 'top' ? 'bg-blue-600 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                            class="px-2 py-0.5 rounded text-[10px] transition">
                                        Atas
                                    </button>
                                    <button type="button" @click="scene.text_position = 'middle'; activePreviewSceneIndex = index"
                                            :class="(scene.text_position || form.textPosition) === 'middle' ? 'bg-blue-600 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                            class="px-2 py-0.5 rounded text-[10px] transition">
                                        Tengah
                                    </button>
                                    <button type="button" @click="scene.text_position = 'bottom'; activePreviewSceneIndex = index"
                                            :class="(scene.text_position || form.textPosition) === 'bottom' ? 'bg-blue-600 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                            class="px-2 py-0.5 rounded text-[10px] transition">
                                        Bawah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Generator Caption Medsos dan Tagar Otomatis -->
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <h3 class="text-sm font-bold text-slate-900 tracking-tight">Caption Medsos dan Tagar Siap Posting</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Sistem otomatis membuatkan teks postingan viral untuk media sosial dalam satu kali klik.</p>
                        </div>
                        <button type="button" 
                                @click="generateSocialCaptions()" 
                                :disabled="isGeneratingCaption"
                                class="px-3.5 py-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-300 text-slate-700 text-xs font-semibold rounded-xl transition shadow-2xs flex items-center gap-1.5 self-start sm:self-auto disabled:opacity-50">
                            <svg x-show="!isGeneratingCaption" class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <svg x-show="isGeneratingCaption" class="animate-spin w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span x-show="!isGeneratingCaption">Buat Ulang Caption AI</span>
                            <span x-show="isGeneratingCaption">Menyusun Caption...</span>
                        </button>
                    </div>

                    <!-- Platform Selector Tabs -->
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                        <button type="button" 
                                @click="activeCaptionPlatform = 'tiktok'" 
                                :class="activeCaptionPlatform === 'tiktok' ? 'bg-slate-900 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-medium'"
                                class="px-3.5 py-1.5 rounded-xl text-xs transition flex items-center gap-1.5">
                            <span>TikTok</span>
                        </button>
                        <button type="button" 
                                @click="activeCaptionPlatform = 'instagram'" 
                                :class="activeCaptionPlatform === 'instagram' ? 'bg-gradient-to-r from-pink-600 to-purple-600 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-medium'"
                                class="px-3.5 py-1.5 rounded-xl text-xs transition flex items-center gap-1.5">
                            <span>Instagram</span>
                        </button>
                        <button type="button" 
                                @click="activeCaptionPlatform = 'shopee'" 
                                :class="activeCaptionPlatform === 'shopee' ? 'bg-orange-600 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-medium'"
                                class="px-3.5 py-1.5 rounded-xl text-xs transition flex items-center gap-1.5">
                            <span>Shopee Video</span>
                        </button>
                    </div>

                    <!-- Platform Guide Note -->
                    <div class="text-[11px] text-slate-500 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2">
                        <span x-show="activeCaptionPlatform === 'tiktok'">Format ringkas dengan hook kuat, ajakan checkout keranjang kuning, dan rekomendasi tagar viral TikTok.</span>
                        <span x-show="activeCaptionPlatform === 'instagram'">Format estetik dengan deskripsi produk mendalam, ajakan klik tautan bio, dan tagar explore Instagram.</span>
                        <span x-show="activeCaptionPlatform === 'shopee'">Format promosi belanja dengan info diskon, ajakan klaim voucher gratis ongkir, dan tagar Shopee Video.</span>
                    </div>

                    <!-- Caption Textarea Preview / Edit -->
                    <div class="relative">
                        <textarea rows="5" 
                                  x-model="captionData[activeCaptionPlatform]" 
                                  placeholder="Menyiapkan teks caption dan rekomendasi tagar viral..."
                                  class="w-full border border-slate-300 rounded-xl p-3.5 text-xs text-slate-800 leading-relaxed font-sans bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"></textarea>
                    </div>

                    <!-- Action Footer: Copy Button & Info -->
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[11px] text-slate-400">
                            Teks dapat langsung diedit atau disalin untuk postingan
                        </span>
                        <button type="button" 
                                @click="copyCaption()"
                                :disabled="!captionData[activeCaptionPlatform]"
                                :class="copiedCaption ? 'bg-emerald-600 text-white' : 'bg-blue-600 hover:bg-blue-700 text-white'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs shadow-blue-500/10 active:scale-[0.98] disabled:opacity-40">
                            <svg x-show="!copiedCaption" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            <svg x-show="copiedCaption" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span x-text="copiedCaption ? 'Tersalin!' : 'Salin Caption'"></span>
                        </button>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <button type="button" @click="saveDraft(); alert('Naskah per babak berhasil disimpan!')" 
                                class="px-4 py-2 border border-blue-600 text-blue-600 hover:bg-blue-50 rounded-md text-xs font-semibold transition flex items-center gap-1.5">
                            <span></span>
                            <span>Simpan Perubahan Naskah</span>
                        </button>
                        <button type="button" @click="currentStep = 1" class="text-xs text-slate-500 hover:text-slate-800 underline">
                            &larr; Kembali ke Parameter Produk Langkah 1
                        </button>
                    </div>

                    <button type="button" @click="triggerRenderRemotion()" :disabled="isRendering" 
                            class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold rounded-lg text-sm transition shadow-md flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span x-show="!isRendering">Render Video MP4 dengan Remotion</span>
                        <span x-show="isRendering" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Sedang Me-render Video - <span x-text="renderProgress + '%'"></span></span>
                        </span>
                    </button>
                </div>

            </div>

            <div class="lg:col-span-5 space-y-4 sticky top-16">
                
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <span>Pratinjau dan Hasil Video</span>
                            <span class="text-blue-600 font-mono font-bold bg-blue-50 px-2 py-0.5 rounded border border-blue-200/60" x-text="form.aspectRatio"></span>
                        </h3>
                        <span class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md border border-slate-200" 
                              x-text="form.duration + ' Detik - ' + formatTemplateName(form.templateStyle)"></span>
                    </div>

                    <!-- Sleek Studio Controls -->
                    <div class="space-y-2.5">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                            <button type="button" @click="selectTemplatePlatform('shopee', '9:16', '#EE4D2D')"
                                    :class="form.templateStyle === 'shopee' && form.aspectRatio === '9:16' ? 'bg-orange-600 text-white font-bold ring-2 ring-orange-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/90'"
                                    class="p-2 rounded-xl text-center transition flex flex-col items-center justify-center gap-0.5">
                                <span class="text-[11px] leading-tight font-semibold">Shopee Flash</span>
                                <span class="text-[9px]" :class="form.templateStyle === 'shopee' && form.aspectRatio === '9:16' ? 'text-white/90 font-medium' : 'text-slate-500'">9:16</span>
                            </button>
                            <button type="button" @click="selectTemplatePlatform('minimalist', '1:1', '#E1306C')"
                                    :class="form.templateStyle === 'minimalist' && form.aspectRatio === '1:1' ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold ring-2 ring-pink-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/90'"
                                    class="p-2 rounded-xl text-center transition flex flex-col items-center justify-center gap-0.5">
                                <span class="text-[11px] leading-tight font-semibold">Instagram</span>
                                <span class="text-[9px]" :class="form.templateStyle === 'minimalist' && form.aspectRatio === '1:1' ? 'text-white/90 font-medium' : 'text-slate-500'">1:1</span>
                            </button>
                            <button type="button" @click="selectTemplatePlatform('corporate', '16:9', '#FF0000')"
                                    :class="form.templateStyle === 'corporate' && form.aspectRatio === '16:9' ? 'bg-red-600 text-white font-bold ring-2 ring-red-300 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/90'"
                                    class="p-2 rounded-xl text-center transition flex flex-col items-center justify-center gap-0.5">
                                <span class="text-[11px] leading-tight font-semibold">YouTube</span>
                                <span class="text-[9px]" :class="form.templateStyle === 'corporate' && form.aspectRatio === '16:9' ? 'text-white/90 font-medium' : 'text-slate-500'">16:9</span>
                            </button>
                            <button type="button" @click="selectTemplatePlatform('bold_kinetic', '9:16', '#FF3366')"
                                    :class="form.templateStyle === 'bold_kinetic' && form.aspectRatio === '9:16' ? 'bg-slate-900 text-white font-bold ring-2 ring-slate-400 shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/90'"
                                    class="p-2 rounded-xl text-center transition flex flex-col items-center justify-center gap-0.5">
                                <span class="text-[11px] leading-tight font-semibold">TikTok Bold</span>
                                <span class="text-[9px]" :class="form.templateStyle === 'bold_kinetic' && form.aspectRatio === '9:16' ? 'text-white/90 font-medium' : 'text-slate-500'">9:16</span>
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1 text-[10px]">
                            <div class="flex items-center gap-1.5 font-semibold text-slate-600">
                                <span>Transisi:</span>
                                <div class="flex p-0.5 bg-slate-100/90 rounded-lg border border-slate-200/80">
                                    <button type="button" @click="setTransitionEffect('slide')"
                                            :class="(form.transitionEffect || 'slide') === 'slide' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded-md transition">Slide</button>
                                    <button type="button" @click="setTransitionEffect('fade')"
                                            :class="form.transitionEffect === 'fade' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded-md transition">Fade</button>
                                    <button type="button" @click="setTransitionEffect('wipe')"
                                            :class="form.transitionEffect === 'wipe' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded-md transition">Wipe</button>
                                    <button type="button" @click="setTransitionEffect('flip')"
                                            :class="form.transitionEffect === 'flip' ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200/60' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded-md transition">Flip</button>
                                </div>
                            </div>

                            <button type="button" @click="showStudioTextControls = !showStudioTextControls"
                                    class="text-[10px] text-blue-600 hover:text-blue-800 font-medium underline flex items-center gap-0.5">
                                <span x-text="showStudioTextControls ? 'Sembunyikan Opsi Teks' : 'Opsi Format Teks'"></span>
                            </button>
                        </div>

                        <div x-show="showStudioTextControls" x-cloak class="p-3 bg-slate-50/90 rounded-xl border border-slate-200 text-[10px] space-y-2">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-1">
                                    <span class="text-slate-600 font-medium">Perataan Teks:</span>
                                    <div class="flex p-0.5 bg-white rounded-lg border border-slate-200">
                                        <button type="button" @click="form.textAlign = 'left'"
                                                :class="form.textAlign === 'left' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Kiri</button>
                                        <button type="button" @click="form.textAlign = 'center'"
                                                :class="form.textAlign === 'center' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Tengah</button>
                                        <button type="button" @click="form.textAlign = 'right'"
                                                :class="form.textAlign === 'right' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Kanan</button>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-slate-600 font-medium">Ukuran Huruf:</span>
                                    <div class="flex p-0.5 bg-white rounded-lg border border-slate-200">
                                        <button type="button" @click="form.textSize = 'small'"
                                                :class="form.textSize === 'small' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Kecil</button>
                                        <button type="button" @click="form.textSize = 'medium'"
                                                :class="form.textSize === 'medium' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Sedang</button>
                                        <button type="button" @click="form.textSize = 'large'"
                                                :class="form.textSize === 'large' ? 'bg-blue-600 text-white font-bold' : 'text-slate-600 hover:text-slate-900'"
                                                class="flex-1 py-1 rounded-md text-center transition">Besar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="!renderedVideoUrl && !isRendering" class="space-y-4">
                        
                        <div class="flex justify-center p-3 bg-slate-50/70 rounded-2xl border border-slate-200/80 overflow-hidden">
                            <div class="relative shadow-2xl border border-slate-700/60 overflow-hidden flex flex-col justify-between transition-all duration-300 select-none bg-black"
                                 :style="getPreviewBoxStyle()">

                                <!-- Panggung Animasi Scene dengan Efek Transisi Menyeluruh -->
                                <div class="absolute inset-0 w-full h-full overflow-hidden" 
                                     style="will-change: transform, opacity, clip-path; backface-visibility: hidden; transform-style: preserve-3d;"
                                     :style="getTransitionAnimStyle()">

                                    <!-- Full-bleed background video / photo -->
                                    <template x-if="getCurrentPreviewImage()">
                                        <img :src="getCurrentPreviewImage()" 
                                             class="w-full h-full object-cover scale-105"
                                             alt="Visual Video">
                                    </template>
                                    <template x-if="!getCurrentPreviewImage()">
                                        <div class="w-full h-full relative overflow-hidden flex items-center justify-center"
                                             :style="'background: radial-gradient(circle at center, ' + (form.accentColor || '#3B82F6') + '30 0%, #0F172A 70%, #020617 100%);'">
                                            <div class="w-48 h-48 rounded-full blur-3xl opacity-30 pointer-events-none"
                                                 :style="'background-color: ' + (form.accentColor || '#3B82F6')"></div>
                                        </div>
                                    </template>

                                    <!-- Cinematic vignette & gradient overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-transparent to-black/80 pointer-events-none"></div>
                                    <div class="absolute inset-0 bg-black/15 pointer-events-none"></div>

                                    <!-- Creator Text Overlay (Positionable: Top, Middle, Bottom) -->
                                    <div class="absolute inset-x-0 z-20 flex flex-col pointer-events-none"
                                         :class="(form.aspectRatio === '16:9' ? 'px-7' : 'px-4') + ' ' + getTextPositionClasses(getActiveScene())">

                                        <div class="w-full flex flex-col" :class="getTextAlignClass(getActiveScene())">
                                            <!-- Optional Tag / Badge -->
                                            <template x-if="getActiveScene().badge">
                                                <div>
                                                    <span class="inline-block px-2.5 py-0.5 rounded-md font-black uppercase tracking-wider text-white shadow-md mb-1.5"
                                                          :class="getBadgeClass(getActiveScene())"
                                                          :style="'background-color: ' + (form.accentColor || '#3B82F6')"
                                                          x-text="getActiveScene().badge"></span>
                                                </div>
                                            </template>

                                            <!-- Headline -->
                                            <h3 class="font-extrabold text-white leading-tight drop-shadow-[0_2px_10px_rgba(0,0,0,0.95)] tracking-tight mb-1"
                                                :class="getHeadlineClass(getActiveScene())"
                                                :style="'font-family: ' + (form.fontFamily === 'impact' ? 'Impact, sans-serif' : form.fontFamily === 'serif' ? 'Georgia, serif' : 'Plus Jakarta Sans, sans-serif')"
                                                x-text="getActiveScene().headline || 'Judul Naskah Babak'"></h3>

                                            <!-- Description -->
                                            <p class="text-white/95 font-medium leading-snug drop-shadow-[0_1px_5px_rgba(0,0,0,0.9)] line-clamp-3"
                                               :class="getDescriptionClass(getActiveScene())"
                                               x-text="getActiveScene().description || 'Keterangan narasi video yang selaras dengan visual.'"></p>
                                        </div>

                                    </div>
                                </div>

                                <!-- Persistent HUD: Top Minimalist Creator Watermark -->
                                <div class="relative z-20 flex items-center justify-between p-3.5 pointer-events-none">
                                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/15 text-[10px] font-bold text-white/95 shadow-sm">
                                        <span class="w-2 h-2 rounded-full" :style="'background-color: ' + (form.accentColor || '#3B82F6')"></span>
                                        <span class="truncate max-w-[110px]" x-text="form.productName || 'Produk'"></span>
                                    </div>
                                    <span class="text-[9px] font-mono font-bold text-white/80 bg-black/45 backdrop-blur-md px-2.5 py-1 rounded-full border border-white/10 shadow-sm"
                                          x-text="'Babak ' + (activePreviewSceneIndex + 1) + '/' + scenes.length"></span>
                                </div>

                                <!-- Floating Toast Notifikasi Transisi Aktif -->
                                <div x-show="transitionToastText"
                                     x-transition:enter="transition ease-out duration-250"
                                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                     x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
                                     class="absolute top-12 left-1/2 -translate-x-1/2 z-30 pointer-events-none px-3.5 py-1 bg-black/85 backdrop-blur-md rounded-full text-white text-[10px] font-bold shadow-lg border border-white/20 whitespace-nowrap">
                                    <span x-text="transitionToastText"></span>
                                </div>

                                <!-- Bottom Minimalist Audio & Progress Indicator -->
                                <div class="relative z-20 p-3 pt-0 pointer-events-none mt-auto space-y-1.5">
                                    <div class="flex items-center justify-between text-[8px] text-white/60 font-medium px-1">
                                        <span class="flex items-center gap-1 truncate max-w-[140px]">
                                            <span>Audio Suno AI</span>
                                            <span>&bull;</span>
                                            <span class="capitalize" x-text="form.musicVibe"></span>
                                        </span>
                                        <span class="font-mono" x-text="form.aspectRatio"></span>
                                    </div>
                                    <div class="flex gap-1 h-1 w-full bg-white/20 rounded-full overflow-hidden backdrop-blur-xs">
                                        <template x-for="(sc, i) in scenes" :key="i">
                                            <div class="flex-1 h-full rounded-full transition-all duration-300"
                                                 :class="i === activePreviewSceneIndex ? 'bg-white shadow-xs' : i < activePreviewSceneIndex ? 'bg-white/60' : 'bg-transparent'"></div>
                                        </template>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-slate-200">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-700">Garis Waktu Babak:</span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="togglePreviewAudio()" 
                                            class="font-bold text-[11px] px-3 py-1 rounded-lg border transition flex items-center gap-1 shadow-2xs"
                                            :class="isPlayingAudio ? 'bg-purple-600 text-white border-purple-700 ring-2 ring-purple-300' : 'bg-purple-50 text-purple-700 border-purple-200 hover:bg-purple-100'">
                                        <span x-text="isPlayingAudio ? 'Jeda Musik' : 'Dengar Musik Suno'"></span>
                                    </button>
                                    <button type="button" @click="playPreviewScenes()" 
                                            class="font-bold text-[11px] px-3 py-1 rounded-lg border transition flex items-center gap-1 shadow-2xs"
                                            :class="isPlayingPreview ? 'bg-blue-600 text-white border-blue-700 ring-2 ring-blue-300' : 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100'">
                                        <span x-text="isPlayingPreview ? 'Jeda Putar' : 'Putar Seluruh Babak'"></span>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                                <template x-for="(s, i) in scenes" :key="i">
                                    <button type="button" @click="changeSceneWithTransition(i)" 
                                            :class="activePreviewSceneIndex === i ? 'bg-blue-600 text-white font-extrabold shadow-sm ring-2 ring-blue-300' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200'" 
                                            class="px-3.5 py-1.5 rounded-xl text-xs transition shrink-0 flex flex-col items-center">
                                        <span class="font-bold" x-text="'Babak ' + (i + 1)"></span>
                                        <span class="text-[9px] opacity-75 font-mono" x-text="s.time_range"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <div class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Siap Render</span>
                                </div>
                                <span class="text-[10px] text-purple-700 font-medium">
                                    Suno AI: <span class="capitalize" x-text="form.musicVibe"></span>
                                </span>
                            </div>
                            <button type="button" @click="startRenderVideo()" :disabled="isRendering"
                                    class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Render Video MP4 Sekarang</span>
                            </button>
                        </div>

                    </div>

                    <div x-show="isRendering" x-cloak class="p-6 text-center space-y-4 bg-slate-50 rounded-xl border border-blue-200">
                        <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl animate-spin">
                            
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-slate-900">Remotion Sedang Me-render Video...</h4>
                            <p class="text-xs text-slate-500" x-text="renderStageText"></p>
                        </div>
                        
                        <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-300" :style="'width: ' + renderProgress + '%'"></div>
                        </div>
                        <span class="text-xs font-mono font-bold text-blue-600" x-text="renderProgress + '%'"></span>

                        <div class="text-[11px] text-slate-400 text-left space-y-1 pt-2 border-t border-slate-200">
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <span></span> <span>Komposisi React: <span class="font-semibold" x-text="formatTemplateName(form.templateStyle)"></span></span>
                            </div>
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <span></span> <span>Struktur: <span class="font-semibold" x-text="scenes.length + ' Scene - ' + form.duration + ' Detik'"></span></span>
                            </div>
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <span></span> <span>Soundtrack Audio: Suno.ai</span>
                            </div>
                        </div>
                    </div>

                    <div x-show="renderedVideoUrl && !isRendering" x-cloak class="space-y-4">
                        <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between text-xs text-emerald-800">
                            <div class="flex items-center gap-1.5 font-bold">
                                <span></span>
                                <span>Video Berhasil Dirender!</span>
                            </div>
                            <span class="text-[10px] bg-emerald-200/80 text-emerald-900 px-2 py-0.5 rounded font-mono font-bold">1080x1920 MP4</span>
                        </div>

                        <div class="rounded-xl overflow-hidden shadow-lg border-2 border-gray-800 bg-black flex justify-center">
                            <video x-ref="renderedVideoPlayer" controls autoplay loop playsinline class="w-full max-h-[380px] object-contain mx-auto" :src="renderedVideoUrl">
                                Browser Anda tidak mendukung pemutar video HTML5.
                            </video>
                        </div>

                        <div class="flex items-center justify-between p-2.5 bg-purple-50 border border-purple-200 rounded-lg text-xs text-purple-900">
                            <div class="flex items-center gap-2">
                                
                                <div>
                                    <div class="font-bold">Soundtrack: Suno AI Commercial Jingle</div>
                                    <div class="text-[10px] text-purple-700">Audio stereo 192 kbps aktif di file MP4</div>
                                </div>
                            </div>
                            <button type="button" @click="unmuteAndPlayVideo()" 
                                    class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-[11px] rounded shadow-xs flex items-center gap-1 transition shrink-0">
                                <span></span>
                                <span>Bunyikan Suara</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-[10px] text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
                            <div>
                                <div class="text-slate-400">Rasio</div>
                                <div class="font-bold text-slate-800 font-mono" x-text="form.aspectRatio"></div>
                            </div>
                            <div>
                                <div class="text-slate-400">Durasi</div>
                                <div class="font-bold text-slate-800" x-text="form.duration + ' Detik'"></div>
                            </div>
                            <div>
                                <div class="text-slate-400">Audio</div>
                                <div class="font-bold text-purple-700">Suno AI BGM</div>
                            </div>
                        </div>

                        <div class="space-y-2 pt-1">
                            <a :href="renderedVideoUrl" download="video-marketing-remotion.mp4" 
                               class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs flex items-center justify-center gap-2 shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Unduh Video MP4</span>
                            </a>

                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="renderedVideoUrl = null" 
                                        class="py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg text-xs transition">
                                    Edit & Render Ulang
                                </button>
                                <a href="{{ route('videos.index') }}" 
                                   class="py-2 border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium rounded-lg text-xs flex items-center justify-center transition">
                                    Buka Riwayat Video &rarr;
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
