<div>
   <!-- Page Header Start -->
	<div class="page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">NOS ACTIVITES</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{ route('acceuil') }}">ACCEUIL</a></li>
								<li class="breadcrumb-item active" aria-current="page">NOS ACTIVITES</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Page Sermons Start -->
    <div class="page-sermons">
        <div class="container">
            <div class="row">
                @forelse ($activities as $activity)
                    @include('partials.activity-card', ['activity' => $activity, 'withDetails' => true])
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune activité pour le moment.</p>
                    </div>
                @endforelse

                @if ($activities->hasPages())
                    <div class="col-lg-12">
                        <div class="page-pagination">
                            {{ $activities->links('livewire::bootstrap') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Page Sermons End -->
</div>
