@if(session('success'))
    <div id="alerta" class="alert alert-success alert-dismissible d-flex align-items-center fade show" role="alert">
        <i class="fa-solid fa-circle-check"></i>
        <strong class="mx-2">Éxito!</strong>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(() => {
            let alerta = document.querySelector('#alerta');
            alerta.classList.remove('show');
            alerta.classList.add('fade');
            setTimeout(() => alerta.remove(), 500);
        }, 4000);
    </script>
@endif