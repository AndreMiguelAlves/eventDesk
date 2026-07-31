<x-layout>
    <x-slot name="titulo">
        Criar Novo Evento - EventDesk
    </x-slot>

    <div style="max-width: 600px; margin: 0 auto; background-color: #1e293b; padding: 30px; border-radius: 10px; border: 1px solid #334155;">
        <h2 style="margin-top: 0; margin-bottom: 20px; color: #f8fafc;">Novo Evento</h2>


        @if ($errors->any())
            <div style="background-color: #7f1d1d; color: #fca5a5; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/eventos" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            @csrf

            <div>
                <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Título do Evento</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Descrição</label>
                <textarea name="descricao" rows="4" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">{{ old('descricao') }}</textarea>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Data e Hora</label>
                    <input type="datetime-local" name="data" value="{{ old('data') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">
                </div>

                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Preço (€)</label>
                    <input type="number" step="0.01" name="preco" placeholder="0.00" value="{{ old('preco', '0.00') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Localização</label>
                    <input type="text" name="localizacao" placeholder="Ex: Lisboa, Online..." value="{{ old('localizacao') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">
                </div>

                <div style="flex: 1;">
                    <label style="display: block; margin-bottom: 5px; color: #cbd5e1; font-size: 14px;">Categoria</label>
                    <select name="categoria" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background-color: #0f172a; color: white;">
                        <option value="Tech">Tech</option>
                        <option value="Música">Música</option>
                        <option value="Desporto">Desporto</option>
                        <option value="Workshops">Workshops</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 10px; display: flex; gap: 10px; justify-content: flex-end;">
                <a href="/" style="padding: 10px 18px; color: #94a3b8; text-decoration: none;">Cancelar</a>
                <button type="submit" class="btn-primary">Publicar Evento</button>
            </div>
        </form>
    </div>
</x-layout>
