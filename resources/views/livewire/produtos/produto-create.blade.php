<div class="container-fluid">
        <div class="d-flex justify-content-center">
        </div>
        <div class="d-flex justify-content-center mt-5">
            <div class="card shadow-lg w-50 mb-2">
                <div class="card-body">
                    <form wire:submit.prevent='store' class="p-5">
                        <div class="mb-3">
                            <h3 class="text-center">Registrar Produto</h3>
                            <label for="exampleInputEmail1" placeholder="" class="form-label bi bi-person"> Nome
                            </label>
                            <input type="text" class="form-control" wire:model='nome' id="name" aria-describedby="name"
                                placeholder="Nome">
                        </div>
                        <div>
                            <label for="exampleInputEmail1" placeholder="" class="form-label 
                                bi bi-envelope"> Valor</label>
                            <input type="number" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" wire:model='valor' placeholder="">
                        </div>
                        <div class="mt-3">
                            <label for="exampleInputPassword1" class="form-label bi bi-lock"> Descrição</label>
                            <input type="text" class="form-control" wire:model='descricao' id="exampleInputPassword1" placeholder="Descrição">
                        </div>  
                        <div class="mt-3">
                            <label for="exampleInputPassword1" class="form-label bi bi-lock"> Quantidade</label>
                            <input type="text" class="form-control" wire:model='quantidade_estoque' id="exampleInputPassword1" placeholder="Quantidade">
                        </div> 

                        <button
                            class="btn btn-primary mt-4" type="submit">Avançar</button>

                    </form>
                </div>
            </div>
        </div>

    </div>
