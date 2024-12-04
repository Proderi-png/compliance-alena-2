<div>
    <x-message-success class="mb-4" />

    <x-content.section>

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Create metting document') }}" />

        {{-- Card body --}}
        <x-content.card-body>
            <div x-data="componentParticipants()">
                <form action="{{ route('consultancies.store') }}" method="POST" x-on:submit.prevent="convert()"
                    wire:submit.prevent="save">

                    @method('POST')
                    <!-- Input oculto con el id del usuario autenticado -->
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">


                    @csrf

                    <h2 class="font-bold text-sm mb-3">Identificación</h2>
                    <x-forms.form-group>

                        {{-- Campo fecha --}}
                        <x-forms.form-control class="md:w-1/4 px-3">
                            <x-forms.label for="date" title="Fecha" />
                            <x-forms.input id="date" name="date" type="date" wire:model.defer="date" autofocus />
                        </x-forms.form-control>

                        {{ $date }}

                        {{-- Campo hora inicio --}}
                        <x-forms.form-control class="md:w-1/4 px-3">
                            <x-forms.label for="date_start" title="Hora inicio" />
                            <x-forms.input id="date_start" name="date_start" type="time"
                                wire:model.defer="date_start" />
                        </x-forms.form-control>

                        {{-- Campo hora fin --}}
                        <x-forms.form-control class="md:w-1/4 px-3">
                            <x-forms.label for="date_end" title="Hora fin" />
                            <x-forms.input id="date_end" name="date_end" type="time" wire:model.defer="date_end" />
                        </x-forms.form-control>

                        {{-- Campo lugar --}}
                        <x-forms.form-control class="md:w-1/4 px-3">
                            <x-forms.label for="place" title="Lugar" />
                            <x-forms.input id="place" name="place" type="text" wire:model.defer="place" />
                        </x-forms.form-control>

                    </x-forms.form-group>

                    <!--
                
                <h2 class="font-bold text-sm mb-3 mt-6">Asistencia - Organizador</h2>
                <x-forms.form-group class="">
                    {{-- Campo nombre completo --}}
                    <x-forms.form-control class="md:w-1/4 px-3">
                        <x-forms.label for="fullname1" title="Nombre completo" />
                        <x-forms.input id="fullname1" type="text"
                            value="{{ Auth::user()->name . ' ' . Auth::user()->lastname }}" />
                    </x-forms.form-control>

                    {{-- Campo cargo --}}
                    <x-forms.form-control class="md:w-1/4 px-3">
                        <x-forms.label for="position1" title="Cargo" />
                        <x-forms.input id="position1" type="text" />
                    </x-forms.form-control>

                    {{-- Campo correo --}}
                    <x-forms.form-control class="md:w-1/4 px-3">
                        <x-forms.label for="email1" title="{{ __('Email') }}" />
                        <x-forms.input id="email1" type="email" value="{{ Auth::user()->email }}" />
                    </x-forms.form-control>
                </x-forms.form-group>

                 -->



                    {{-- TODO: Input oculto con los participantes --}}
                    <input type="hidden" x-model="participantJson" wire:model.defer="participantJson">

                    <template x-for="(participant, index) in participantList" x-bind:key="index">
                        <div class="field mt-6">
                            <div class="flex items-center gap-3 mb-3">

                                <h2 class="font-bold text-sm">Asistencia <span x-text="index + 1"></span></h2>
                                {{-- El boton no le aparecerá al primer elemento --}}
                                <template x-if="index > 0">
                                    <button type="button" x-on:click="removeField(index)"
                                        class="btn btn-square btn-accent btn-xs">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </template>
                            </div>

                            <x-forms.form-group>
                                {{-- Campo nombre completo --}}
                                <x-forms.form-control class="md:w-1/4 px-3">
                                    <x-forms.label for="fullname" title="Nombre completo" />
                                    <x-forms.input id="fullname" type="text" x-model="participant.fullname"
                                        wire:model.defer="participants.index" x-bind:value="participant.fullname" />
                                </x-forms.form-control>

                                {{-- Campo cargo --}}
                                <x-forms.form-control class="md:w-1/4 px-3">
                                    <x-forms.label for="position" title="Cargo" />
                                    <x-forms.input id="position" type="text" x-model="participant.position"
                                        x-bind:value="participant.position" wire:model.defer="participants.index" />
                                </x-forms.form-control>

                                {{-- Campo correo --}}
                                <x-forms.form-control class="md:w-1/4 px-3">
                                    <x-forms.label for="email" title="{{ __('Email') }}" />
                                    <x-forms.input id="email" type="email" x-model="participant.email"
                                        wire:model.defer="participants.index" x-bind:value="participant.email" />
                                </x-forms.form-control>

                                {{-- Campo tipo --}}
                                <x-forms.form-control class="md:w-1/4 px-3">
                                    <x-forms.label for="type" title="{{ __('Type') }}" />
                                    <x-forms.select x-model="participant.type" wire:model.defer="participants.index">
                                        <option value="organizador">Organizador</option>
                                        <option value="participante">Participante</option>
                                    </x-forms.select>
                                </x-forms.form-control>

                            </x-forms.form-group>
                        </div>
                    </template>


                    <button type="button" class="btn btn-xs btn-success gap-2 mt-4" x-on:click="addField()">
                        <i class="fa-solid fa-plus"></i>
                        Añadir otro
                    </button>



                    <h2 class="font-bold text-sm mb-3 mt-6">Detalles</h2>
                    <x-forms.form-group>
                        {{-- Campo objetivo --}}
                        <x-forms.form-control class="md:w-1/2 px-3">
                            <x-forms.label for="objective" title="Objetivo" />
                            <x-forms.textarea id="objective" name="objective" wire:model.defer="objective" />
                        </x-forms.form-control>
                    </x-forms.form-group>

                    <x-forms.form-group>
                        {{-- Campo agenda de trabajo --}}
                        <x-forms.form-control class="md:w-1/2 px-3">
                            <x-forms.label for="work_schedule" title="Agenda de trabajo" />
                            <x-forms.textarea id="work_schedule" name="work_schedule"
                                wire:model.defer="work_schedule" />
                        </x-forms.form-control>
                    </x-forms.form-group>

                    <x-forms.form-group>
                        {{-- Campo actividades realizadas --}}
                        <x-forms.form-control class="md:w-1/2 px-3">
                            <x-forms.label for="performed_activities" title="Actividades realizadas" />
                            <x-forms.textarea id="performed_activities" name="performed_activities"
                                wire:model.defer="performed_activities" />
                        </x-forms.form-control>
                    </x-forms.form-group>

                    <x-forms.form-group>
                        {{-- Campo conclusiones y compromisos --}}
                        <x-forms.form-control class="md:w-1/2 px-3">
                            <x-forms.label for="conclusions_and_commitments" title="Conclusiones y compromisos" />
                            <x-forms.textarea id="conclusions_and_commitments" name="conclusions_and_commitments"
                                wire:model.defer="conclusions_and_commitments" />
                        </x-forms.form-control>
                    </x-forms.form-group>

                    <div class="flex items-center justify-end mt-4">
                        <x-forms.button class="ml-3">
                            {{ __('Create') }}
                        </x-forms.button>
                    </div>
                </form>

            </div>
        </x-content.card-body>

    </x-content.section>

</div>
