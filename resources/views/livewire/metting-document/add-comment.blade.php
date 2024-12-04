<div class="space-y-8">

    @if ($alreadyCommented == false)
        <h3 class="text-lg font-bold text-center">De todas formas si desea enviar un comentario o sugerencia,
            lo puede hacer a continuación. <div class="badge badge-info">Opcional</div>
        </h3>

        <form method="POST" wire:submit.prevent="sendComment" class="space-y-6">
            @csrf
            <x-forms.form-control>
                <x-forms.label for="comment" title="Comentarios y/o sugerencias" />
                <x-forms.textarea id="comment" wire:model.defer="comment" placeholder="Escribe aquí" />
                <x-forms.error input="comment" />
            </x-forms.form-control>

            <div class="flex flex-wrap gap-4 items-center justify-start">
                <x-forms.button class="btn-primary" id="btn-create" wire:target="sendComment">
                    <span wire:loading.remove wire:target="sendComment">Enviar comentario</span>
                    <span wire:loading wire:target="sendComment">Enviando</span>
                </x-forms.button>
            </div>
        </form>
    @else
        <h1 class="text-xl font-bold my-6 text-center">Todo listo, no hay nada pendiente, ya puede cerrar esta página.
        </h1>
    @endif

</div>
