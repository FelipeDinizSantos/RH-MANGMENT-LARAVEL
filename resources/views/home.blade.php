<x-layouts.layout-app page-title='Home'>

    <div class="w-100 p-4">
        <h3>
            Home
        </h3>

        <hr />

        <div class="d-flex">
            <x-info-title-value item-title="Total de Colaboradores" :item-value="$data['qtd_colaborators']" />
            <x-info-title-value item-title="Total de Colaboradores" :item-value="$data['qtd_deleted_colaborators']" />
            <x-info-title-value item-title="Total de Colaboradores" :item-value="$data['total_salary']" />
        </div>

        <hr />

        <div class="d-flex">
            <x-info-title-collection item-title="Colaboradores por departamento" :collection="$data['qtd_colaborators_per_department']" />
            <x-info-title-collection item-title="Salário total por departamento" :collection="$data['total_salary_per_department']" />
        </div>
    </div>

</x-layouts.layout-app>
