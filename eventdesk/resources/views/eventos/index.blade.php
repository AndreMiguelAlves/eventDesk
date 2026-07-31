<x-layout>
    <x-slot name="titulo">
        Descobrir Eventos - EventDesk
    </x-slot>


    @if(session('mensagem'))
        <div style="background-color: #065f46; color: #34d399; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
            {{ session('mensagem') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="margin: 0;">Próximos Eventos</h2>
    </div>


    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @forelse ($eventos as $evento)
            <div style="background-color: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="background-color: #0284c7; color: white; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 20px;">
                            {{ $evento->categoria }}
                        </span>
                        <span style="color: #94a3b8; font-size: 14px;">
                            {{ $evento->preco > 0 ? $evento->preco . ' €' : 'Gratuito' }}
                        </span>
                    </div>

                    <h3 style="margin: 10px 0; color: #f8fafc;">{{ $evento->titulo }}</h3>
                    <p style="color: #94a3b8; font-size: 14px; line-height: 1.5;">
                        {{ Str::limit($evento->descricao, 90) }}
                    </p>
                </div>

                <div style="margin-top: 20px; border-top: 1px solid #334155; padding-top: 15px; font-size: 13px; color: #cbd5e1; display: flex; flex-direction: column; gap: 5px;">
                    <div> {{ $evento->localizacao }}</div>
                    <div> {{ \Carbon\Carbon::parse($evento->data)->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        @empty
            <p style="color: #94a3b8; grid-column: 1 / -1;">Nenhum evento agendado neste momento. Sejas o primeiro a criar um! </p>
        @endforelse
    </div>
</x-layout>
