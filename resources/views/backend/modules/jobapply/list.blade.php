@if (session()->has('success'))
    <div class="alert alert-success" role="alert">
        {{session('success')}}
    </div>
@endif
@if (session()->has('error'))
    <div class="alert alert-danger" role="alert">
        {{session('error')}}
    </div>
@endif
<div class="card card-custom">
    <!--begin::Header-->
    <div class="card-header border-0 py-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label font-weight-bolder text-dark">Bütün İş Başvuruları</span>
            <span class="text-muted mt-3 font-weight-bold font-size-sm">Aşağıda sistemde yer alan bütün iş başvuruları
                görebilirsiniz.</span>
        </h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body py-0">
        <!--begin::Table-->
        @if(count($jobapplies) > 0)
            <div class="table-responsive">
                <table class="table table-head-custom table-vertical-center" id="kt_advance_table_widget_4">
                    <thead>
                        <tr class="text-left">
                            <th style="max-width: 30px">ID</th>
                            <th style="min-width: 200px">Adı Soyadı</th>
                            <th style="min-width: 200px">Ofis</th>
                            <th style="min-width: 200px">Telefon</th>
                            <th style="min-width: 50px">CV</th>
                            <th style="min-width: 50px">Başvuru Tarihi</th>
                            <th class="pr-0 text-right pr-3" style="min-width: 160px">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jobapplies as $job)
                            <tr>
                                <td>#{{ $job->id }}</td>
                                <td>
                                    <span
                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $job->fullname }}</span>
                                    <span class="text-muted font-weight-bold">{{ optional($job->job_detail)->title ?? 'İlan silinmiş' }}</span>
                                </td>
                                <td>
                                    @php
                                        $offices = [];
                                        // job_detail varsa ve offices null değilse dön
                                        if (isset($job->job_detail) && isset($job->job_detail->offices)) {
                                            foreach ($job->job_detail->offices as $of) {
                                                $offices[] = $of->office->title ?? 'Bilinmeyen Ofis';
                                            }
                                        }
                                        $officenames = count($offices) > 0 ? implode(", ", $offices) : 'Ofis Atanmamış';
                                    @endphp
                                    <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $officenames }}</span>
                                </td>
                                <td>
                                    <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $job->phone }}</span>
                                </td>
                                <td>
                                    @if(!is_null($job->cv))
                                        <a href="{{ route('admin.jobapply_cv', $job->ja_guid) }}">İndir</a>
                                    @else
                                        <i class="flaticon2-cross text-danger"></i>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ optional($job->created_at)->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</td>
                                <td class="pr-0 text-right pr-2">
                                    <a href="#" data-toggle="modal" data-target="#delete_{{ $job->ja_guid }}" title="Sil"
                                        class="btn btn-icon btn-light btn-hover-primary btn-sm">
                                        <span class="svg-icon svg-icon-md svg-icon-primary">
                                            <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/General/Trash.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"></rect>
                                                    <path
                                                        d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                                        fill="#000000" fill-rule="nonzero"></path>
                                                    <path
                                                        d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                                        fill="#000000" opacity="0.3"></path>
                                                </g>
                                            </svg>
                                            <!--end::Svg Icon-->
                                        </span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @foreach($jobapplies as $job)
                <div class="modal fade" id="delete_{{ $job->ja_guid }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <form action="{{ route('admin.jobapply_delete', $job->ja_guid) }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Başvuruyu Sil</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Kapat">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-2"><strong>{{ $job->fullname }}</strong> adlı kişinin başvurusunu silmek istediğinize emin misiniz?</p>
                                <p class="text-muted mb-0">Başvurunun CV dosyası da sunucudan kalıcı olarak silinir.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Vazgeç</button>
                                <button type="submit" class="btn btn-danger">Sil</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-secondary">
                Sistemde kayıtlı bir iş başvurusu bulunmamaktadır.
            </div>
        @endif
        <!--end::Table-->
    </div>
    <!--end::Body-->
    @if($jobapplies->lastPage() > 1)
        <div class="card-footer">
            {{ $jobapplies->links('backend.modules.global.paginator', ['paginator' => $jobapplies]) }}
        </div>
    @endif
</div>