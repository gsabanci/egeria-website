@extends('backend.layouts.master')
@section('title', 'IFS Cloud Sürümleri - Yönetici Paneli')

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="card card-custom">
        <div class="card-header border-0 py-5 flex-wrap">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label font-weight-bolder text-dark">IFS Cloud Sürümleri</span>
                <span class="text-muted mt-3 font-weight-bold font-size-sm">
                    Sitede <a href="{{ route('releases') }}" target="_blank" rel="noopener">/ifs-cloud-surumleri</a>
                    sayfasında listelenir. Her dil ayrı kayıttır; çevirisi olmayan dilde sürüm görünmez.
                    Küçük sıra numarası önce gösterilir.
                </span>
            </h3>
            <div class="card-toolbar">
                <div class="btn-group btn-group-sm mr-3" role="group" aria-label="Dil filtresi">
                    <a href="{{ route('admin.releases') }}" class="btn {{ request('lang') ? 'btn-light' : 'btn-primary' }}">Tümü</a>
                    @foreach ($languages as $lang)
                        <a href="{{ route('admin.releases', ['lang' => $lang->code]) }}"
                            class="btn {{ request('lang') === $lang->code ? 'btn-primary' : 'btn-light' }}">{{ strtoupper($lang->code) }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card-body py-0">
            <div class="table-responsive">
                <table class="table table-head-custom table-vertical-center">
                    <thead>
                        <tr class="text-left">
                            <th style="min-width: 90px">Sürüm</th>
                            <th style="min-width: 260px">Başlık</th>
                            <th>Dil</th>
                            <th>Sıra</th>
                            <th>Yenilik</th>
                            <th>Durum</th>
                            <th class="pr-0 text-right" style="min-width: 220px">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($releases as $release)
                            @php $missing = $languages->pluck('code')->diff($releases->where('slug', $release->slug)->pluck('lang_code')); @endphp
                            <tr>
                                <td><span class="label label-lg label-light-primary label-inline font-weight-bolder">{{ $release->version }}</span></td>
                                <td>
                                    <a href="{{ route('admin.release_edit', $release->release_guid) }}"
                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $release->title }}</a>
                                    <span class="text-muted font-weight-bold">/ifs-cloud-surumleri/{{ $release->slug }}
                                        @if ($release->release_label) · {{ $release->release_label }} @endif</span>
                                </td>
                                <td><span class="badge badge-light-primary font-weight-bolder">{{ strtoupper($release->lang_code) }}</span></td>
                                <td>{{ $release->queue }}</td>
                                <td>{{ count((array) $release->highlights) }}</td>
                                <td>
                                    @if ($release->is_active)
                                        <span class="label label-lg label-light-success label-inline">Aktif</span>
                                    @else
                                        <span class="label label-lg label-light-danger label-inline">Pasif</span>
                                    @endif
                                </td>
                                <td class="pr-0 text-right text-nowrap">
                                    @if (!request('lang') && $missing->isNotEmpty())
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-toggle="dropdown">Çevir</button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                @foreach ($missing as $code)
                                                    <a class="dropdown-item" href="{{ route('admin.release_create', ['from' => $release->release_guid, 'lang' => $code]) }}">{{ strtoupper($code) }} kaydı oluştur</a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    <a href="{{ route('admin.release_edit', $release->release_guid) }}" class="btn btn-light-primary btn-sm">Düzenle</a>
                                    <form action="{{ route('admin.release_delete', $release->release_guid) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('{{ $release->version }} ({{ strtoupper($release->lang_code) }}) silinsin mi?');">
                                        @csrf
                                        <button type="submit" class="btn btn-light-danger btn-sm">Sil</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted py-10">Henüz sürüm eklenmemiş.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
