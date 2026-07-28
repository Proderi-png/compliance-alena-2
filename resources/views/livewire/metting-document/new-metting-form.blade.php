<div>
    <x-message-success class="mb-4" />

    <x-content.section>

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Crear Nueva Acta de Reunion') }}" />

        <form method="POST" wire:submit.prevent="submit" class="space-y-6">
            @csrf

            {{-- Division de grilla principal --}}
            <div class="grid gap-6 grid-cols-1 sm:grid-cols-1">
                {{-- Cuanto espacio va a ocupar el div dentro de la grilla padre --}}
                <div class="col-span-1 sm:col-span-1">
                    {{-- Aqui podemos seguir diviendo la grilla --}}
                    <div class="grid gap-6 grid-cols-1">

                        <div class="col-span-full">
                            {{-- Esto cumple la funcion de dividir los campos dentro del card --}}
                            <x-forms.form-group class="sm:grid-cols-3">

                                <x-forms.form-control>
                                    <x-forms.label for="name" title="Nombre de acta" required />
                                    <x-forms.input type="text" id="name" wire:model.defer="name" required
                                        autofocus autocomplete="zmxncbv" />
                                    <x-forms.error input="name" />
                                </x-forms.form-control>

                                <x-forms.form-control>
                                    <x-forms.label for="customer" title="{{ __('Customer') }}" required />
                                    <x-forms.select id="customer" wire:model.defer="customer" required>
                                        <option selected value="">{{ __('Select') }}</option>
                                        {{-- Listar array de customers --}}
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}
                                            </option>
                                        @endforeach
                                    </x-forms.select>
                                    <x-forms.error input="customer" />
                                </x-forms.form-control>

                                <x-forms.form-control>
                                    <x-forms.label for="date" title="Fecha" required />
                                    <x-forms.input id="date" name="date" type="date" wire:model.defer="date"
                                        required />
                                    <x-forms.error input="date" />
                                </x-forms.form-control>

                                <x-forms.form-control>
                                    <x-forms.label for="date_start" title="Hora inicio" required />
                                    <x-forms.input id="date_start" name="date_start" type="time"
                                        wire:model.defer="date_start" required />
                                    <x-forms.error input="date_start" />
                                </x-forms.form-control>

                                <x-forms.form-control>
                                    <x-forms.label for="date_end" title="Hora fin" required />
                                    <x-forms.input id="date_end" name="date_end" type="time"
                                        wire:model.defer="date_end" required />
                                    <x-forms.error input="date_end" />
                                </x-forms.form-control>

                                <x-forms.form-control>
                                    <x-forms.label for="modality" title="Modalidad" required />
                                    <x-forms.select id="modality" wire:model.defer="modality" name="modality" required>
                                        <option selected value="virtual">Virtual</option>
                                        <option value="presencial">Presencial</option>
                                    </x-forms.select>
                                    <x-forms.error input="modality" />
                                </x-forms.form-control>

                            </x-forms.form-group>

                        </div>

                        <div x-data="{ openDropdown: @entangle('openSearch') }">
                            <x-forms.form-group class="sm:grid-cols-3">
                                <x-forms.form-control class="relative">
                                    <x-forms.label for="search" title="Buscar asistente" />
                                    <span id="assistant-message-added" class="text-xs text-info hidden"></span>
                                    <div class="flex items-center">
                                        <span
                                            class="px-3 py-2 h-12 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </span>
                                        <input type="text" id="search" placeholder="Buscar por nombre o correo"
                                            class="input input-bordered w-full rounded-l-none border-l-0"
                                            wire:model.live.debounce.300ms="search" autocomplete="off">
                                    </div>
                                    <div class="absolute w-full z-40 mt-1" x-show="openDropdown"
                                        @click.away="openDropdown = false; $wire.search = ''; $wire.openSearch = false;"
                                        x-transition>

                                        <ul
                                            class="menu bg-base-100 p-2 rounded-box w-full border shadow-lg max-h-96 overflow-y-auto">
                                            <li class="menu-title pb-2">
                                                <span class="text-sm">
                                                    Seleccione un asistente o
                                                    <a wire:click="addInput(); openDropdown = false; $wire.search = ''; $wire.openSearch = false;"
                                                        class="link cursor-pointer">cree uno</a>
                                                </span>
                                            </li>
                                            @forelse ($searchAssistants as $assistant)
                                                <li class="hover-bordered border-t rounded-lg">
                                                    <a class="flex flex-col gap-1 text-sm cursor-pointer"
                                                        wire:click="addInputFromSearch('{{ $assistant->id }}', '{{ $assistant->fullname }}', '{{ $assistant->position }}', '{{ $assistant->email }}'); openDropdown = false; $wire.search = ''; $wire.openSearch = false;">
                                                        <span
                                                            class="text-left font-semibold">{{ $assistant->fullname }}</span>
                                                        <span
                                                            class="text-xs text-gray-600">{{ $assistant->position }}</span>
                                                        <span
                                                            class="text-xs text-gray-500">{{ $assistant->email }}</span>
                                                    </a>
                                                </li>
                                            @empty
                                                <li>
                                                    <p class="text-sm font-semibold pointer-events-none text-gray-500">
                                                        Ningún registro coincidente.
                                                    </p>
                                                </li>
                                            @endforelse
                                        </ul>


                                    </div>
                                </x-forms.form-control>
                            </x-forms.form-group>
                        </div>

                        @foreach ($inputs as $key => $input)
                            <div class="flex items-center gap-3">
                                <h2 class="font-bold text-sm">Asistencia</h2>
                                {{-- El boton no le aparecerá al primer elemento --}}
                                @if ($key > 0)
                                    <x-forms.button type="button" id="btn-remove-input-{{ $key }}"
                                        wire:click="removeInput({{ $key }})"
                                        wire:target="removeInput({{ $key }})"
                                        class="btn-square btn-accent btn-xs">
                                        <span wire:loading.remove wire:target="removeInput({{ $key }})">
                                            <i class="fa-solid fa-xmark"></i>
                                        </span>
                                    </x-forms.button>
                                @endif
                            </div>

                            <div class="col-span-full">
                                <x-forms.input type="hidden" id="input_{{ $key }}_id"
                                    wire:model.defer="inputs.{{ $key }}.id" />

                                <x-forms.form-group class="sm:grid-cols-4">
                                    {{-- Campo nombre completo --}}
                                    <x-forms.form-control>
                                        <x-forms.label for="input_{{ $key }}_fullname"
                                            title="Nombre completo" required />
                                        <x-forms.input type="text" id="input_{{ $key }}_fullname"
                                            wire:model.defer="inputs.{{ $key }}.fullname" required
                                            autocomplete="zmxncbv" />
                                        <x-forms.error input="inputs.{{ $key }}.fullname" />
                                    </x-forms.form-control>

                                    {{-- Campo cargo --}}
                                    <x-forms.form-control>
                                        <x-forms.label for="position" title="Cargo" required />
                                        <x-forms.input type="text" id="input_{{ $key }}_position"
                                            wire:model.defer="inputs.{{ $key }}.position" required
                                            autocomplete="zmxncbv" />
                                        <x-forms.error input="inputs.{{ $key }}.position" />
                                    </x-forms.form-control>

                                    {{-- Campo correo --}}
                                    <x-forms.form-control>
                                        <x-forms.label for="email" title="{{ __('Email') }}" required />
                                        <x-forms.input type="email" id="input_{{ $key }}_email"
                                            wire:model.defer="inputs.{{ $key }}.email" required
                                            autocomplete="zmxncbv" />
                                        <x-forms.error input="inputs.{{ $key }}.email" />
                                    </x-forms.form-control>

                                    {{-- Campo tipo --}}
                                    <x-forms.form-control>
                                        <x-forms.label for="type" title="Tipo" required />
                                        @if ($key > 0)
                                            <x-forms.select id="input_{{ $key }}_type"
                                                wire:model.defer="inputs.{{ $key }}.type" required>
                                                <option value="Participante">Participante</option>
                                                <option value="Organizador">Organizador</option>
                                            </x-forms.select>
                                        @else
                                            <x-forms.select id="input_{{ $key }}_type"
                                                wire:model.defer="inputs.{{ $key }}.type" disabled required>
                                                <option selected value="Organizador">Organizador</option>
                                                <option value="Participante">Participante</option>
                                            </x-forms.select>
                                        @endif
                                        <x-forms.error input="inputs.{{ $key }}.type" />

                                    </x-forms.form-control>
                                </x-forms.form-group>
                            </div>
                        @endforeach

                        <div class="col-span-full">
                            <x-forms.button type="button" id="btn-add-input" class="btn-xs" wire:click="addInput"
                                wire:target="addInput">
                                <span>Agregar otro campo</span>
                            </x-forms.button>
                        </div>


                        <div class="col-span-full">
                            {{-- Esto cumple la funcion de dividir los campos dentro del card --}}
                            <x-forms.form-group class="sm:grid-cols-1">

                                {{-- Campo objetivo --}}
                                <x-forms.form-control>
                                    <x-forms.label for="objective" title="Objetivo" required />
                                    <x-forms.textarea id="objective" name="objective" wire:model.defer="objective"
                                        required />
                                    <x-forms.error input="objective" />
                                </x-forms.form-control>

                                {{-- Campo agenda de trabajo --}}
                                <x-forms.form-control>
                                    <x-forms.label for="work_schedule" title="Agenda de trabajo" required />
                                    <x-forms.textarea id="work_schedule" name="work_schedule"
                                        wire:model.defer="work_schedule" required />
                                    <x-forms.error input="work_schedule" />
                                </x-forms.form-control>

                                {{-- Campo actividades realizadas --}}
                                <x-forms.form-control>
                                    <x-forms.label for="performed_activities" title="Actividades realizadas"
                                        required />
                                    <x-forms.textarea id="performed_activities" name="performed_activities"
                                        wire:model.defer="performed_activities" required />
                                    <x-forms.error input="performed_activities" />
                                </x-forms.form-control>

                                {{-- Campo conclusiones y compromisos --}}
                                <x-forms.form-control>
                                    <x-forms.label for="conclusions_and_commitments"
                                        title="Conclusiones y compromisos" required />
                                    <x-forms.textarea id="conclusions_and_commitments"
                                        name="conclusions_and_commitments"
                                        wire:model.defer="conclusions_and_commitments" required />
                                    <x-forms.error input="conclusions_and_commitments" />
                                </x-forms.form-control>

                                {{-- Fotos de evidencia --}}
                                <x-forms.form-control class="sm:col-span-3">
                                    <x-forms.label for="evidencePhotos" title="Fotos de evidencia" />
                                    {{ $this->form }}
                                </x-forms.form-control>

                            </x-forms.form-group>

                        </div>

                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-4 items-center justify-start">
                <x-forms.button class="btn-primary" id="btn-create" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">{{ __('Crear Nueva Acta') }}</span>
                    <span wire:loading wire:target="submit">Cargando</span>
                </x-forms.button>
                <a href="{{ route('metting-documents.index') }}" class="btn btn-info">
                    <span>{{ __('Cancelar') }}</span>
                </a>
            </div>
        </form>

    </x-content.section>

</div>
