@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])


<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div id="fileManager"></div>
            </div>
        </div>
    </div>
</div>
