<div class="container-fluid">
        <div class="d-flex justify-content-center">
        </div>
        <div class="d-flex justify-content-center mt-5">
            <div class="card shadow-lg w-50 mb-2">
                <div class="card-body">
                    <form wire:submit.prevent='store' class="p-5">
                        <div class="mb-3">
                            <h3 class="text-center">Cadastra-se</h3>
                            <label for="exampleInputEmail1" placeholder="" class="form-label bi bi-person"> Nome
                                Completo</label>
                            <input type="text" class="form-control" wire:model='nome' id="name" aria-describedby="name"
                                placeholder="Seu nome">
                        </div>
                        <div>
                            <label for="exampleInputEmail1" placeholder="" class="form-label 
                                bi bi-envelope"> Email</label>
                            <input type="email" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" wire:model='email' placeholder="seu@email.com">
                        </div>
                        <div class="mt-2">
                            <label for="exampleInputPassword1" class="form-label bi bi-lock"> CPF</label>
                            <input type="text" class="form-control" wire:model='cpf' id="exampleInputPassword1" placeholder="Seu CPF">
                        </div>  

                        <button
                            class="btn btn-primary mt-4" type="submit">Avançar</button>

                    </form>
                </div>
            </div>
        </div>

    </div>
