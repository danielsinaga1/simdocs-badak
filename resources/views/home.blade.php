@extends('layouts.app')
@section('title','Dashboard - Sistem Manajemen Dokumen Rumah Sakit')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet">
<style>
    .dashboard-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border: none;
        border-radius: 12px;
    }
    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .stat-card.green {
        background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    }
    .stat-card.blue {
        background: linear-gradient(135deg, #3498db 0%, #85c1e9 100%);
    }
    .stat-card.orange {
        background: linear-gradient(135deg, #f39c12 0%, #f7dc6f 100%);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .stat-icon {
        font-size: 3rem;
        opacity: 0.8;
        float: right;
        margin-top: -10px;
    }
    .activity-timeline {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .quick-upload-form {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
    }
    .hospital-header {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }
</style>
@stop
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
    function gotoUpload() {
        var docId = $("#document_id").val();
        if(!docId) {
            alert('Silakan pilih dokumen terlebih dahulu');
            return false;
        }
        var urlToUp = "{{route('documents.files.create', '')}}"+"/"+docId;
        console.log(urlToUp);
        window.location.href = urlToUp;
        return false;
    }
    $(function () {
        // Initialize Select2
        $('.select2').select2({
            placeholder: 'Pilih dokumen...',
            allowClear: true
        });
        
        $('#activityrange').daterangepicker(
            {
                ranges   : {
                    'Hari Ini'       : [moment(), moment()],
                    'Kemarin'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '7 Hari Terakhir' : [moment().subtract(6, 'days'), moment()],
                    '30 Hari Terakhir': [moment().subtract(29, 'days'), moment()],
                    'Bulan Ini'  : [moment().startOf('month'), moment().endOf('month')],
                    'Bulan Lalu'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                startDate: moment().subtract(29, 'days'),
                endDate  : moment(),
                locale: {
                    format: 'DD/MM/YYYY',
                    separator: ' - ',
                    applyLabel: 'Terapkan',
                    cancelLabel: 'Batal',
                    fromLabel: 'Dari',
                    toLabel: 'Sampai',
                    customRangeLabel: 'Kustom',
                    weekLabel: 'M',
                    daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                    monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
                }
            },
            function (start, end) {
                $('#activityrange span').html(start.format('DD MMMM YYYY') + ' - ' + end.format('DD MMMM YYYY'));
                $('#activity_range').val(start.format('YYYY-MM-DD') + 'to' + end.format('YYYY-MM-DD'));
            }
        );
        @if(request()->has('activity_range'))
            var dates = '{{request('activity_range')}}'.split('to');
            var start = moment(dates[0]);
            var end = moment(dates[1]);
            $('#activityrange span').html(start.format('DD MMMM YYYY') + ' - ' + end.format('DD MMMM YYYY'));
        @endif
    });
</script>
@stop
@section('content')
    <!-- Hospital Header -->
    <div class="hospital-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-1"><i class="fas fa-hospital me-3"></i>Dashboard Sistem Manajemen Dokumen</h2>
                <p class="mb-0 opacity-75">Rumah Sakit - Sistem Terpadu Manajemen Dokumen Medis</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="fs-5">
                    <i class="fas fa-calendar-alt me-2"></i>
                    {{ \Carbon\Carbon::now()->format('d F Y') }}
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Quick Upload Section -->
        <div class="col-lg-8 mb-4">
            <div class="card dashboard-card h-100">
                <div class="quick-upload-form">
                    <div class="d-flex align-items-center justify-content-center mb-4">
                        <i class="fas fa-cloud-upload-alt fs-1 me-3"></i>
                        <div>
                            <h4 class="mb-1">Upload Dokumen Cepat</h4>
                            <p class="mb-0 opacity-75">Upload dokumen medis dengan mudah dan cepat</p>
                        </div>
                    </div>
                    
                    <form action="#" onsubmit="return gotoUpload()" class="mx-auto" style="max-width: 400px;">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih {{ucfirst(config('settings.document_label_singular'))}}</label>
                            <select name="document_id" id="document_id" class="form-select form-select-lg select2" required>
                                <option value="">-- Pilih Dokumen --</option>
                                @foreach ($documents as $document)
                                    @can('view',$document)
                                        <option value="{{$document->id}}">{{$document->name}}</option>
                                    @endcan
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-light btn-lg px-4 py-2 fw-bold">
                            <i class="fas fa-upload me-2"></i>Upload Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="col-lg-4">
            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="fas fa-folder-medical"></i>
                </div>
                <h3 class="mb-1">{{$documentCounts}}</h3>
                <p class="mb-1 fw-bold">{{ucfirst(config('settings.document_label_plural'))}}</p>
                <small class="opacity-75">
                    <i class="fas fa-file-alt me-1"></i>
                    Berisi {{$filesCounts}} {{ucfirst(config('settings.file_label_plural'))}}
                </small>
            </div>
            
            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="mb-1">{{$tagCounts}}</h3>
                <p class="mb-1 fw-bold">{{ucfirst(config('settings.tags_label_plural'))}}</p>
                <small class="opacity-75">
                    <i class="fas fa-database me-1"></i>
                    Total {{ucfirst(config('settings.tags_label_plural'))}} dalam sistem
                </small>
            </div>
        </div>
    </div>

    <!-- Activity Section -->
    <div class="row">
        <div class="col-12">
            <div class="card dashboard-card">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">
                            <i class="fas fa-activity text-primary me-2"></i>
                            Aktivitas Sistem
                        </h5>
                        <p class="text-muted mb-0">Riwayat aktivitas terbaru dalam sistem</p>
                    </div>
                    <div class="d-flex gap-2">
                        {!! Form::open(['method' => 'get','class' => 'd-flex gap-2 align-items-center']) !!}
                            {!! Form::hidden('activity_range', '', ['id' => 'activity_range']) !!}
                            <button type="button" id="activityrange" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-calendar"></i>&nbsp;
                                <span>Pilih Tanggal</span> <i class="fas fa-caret-down"></i>
                            </button>
                            {!! Form::button('<i class="fas fa-filter"></i>&nbsp;Filter', ['class' => 'btn btn-primary btn-sm','type'=>'submit']) !!}
                        {!! Form::close() !!}
                    </div>
                </div>
                
                <div class="card-body">
                    @if($activities->count() > 0)
                        <div class="activity-timeline">
                            @foreach ($activities->groupBy(function($activity) { return $activity->created_at->format('Y-m-d'); }) as $date => $dayActivities)
                                <div class="mb-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="badge bg-primary px-3 py-2 me-3">
                                            <i class="fas fa-calendar-day me-1"></i>
                                            {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
                                        </div>
                                        <hr class="flex-grow-1">
                                    </div>
                                    
                                    @foreach ($dayActivities as $activity)
                                        @can('view',$activity->document)
                                        <div class="d-flex mb-3 p-3 bg-light rounded-3">
                                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <div class="fw-bold text-dark">{!! $activity->activity !!}</div>
                                                        <small class="text-muted">
                                                            <i class="fas fa-user me-1"></i>{{ $activity->createdBy->name }}
                                                        </small>
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>
                                                        {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        @endcan
                                    @endforeach
                                </div>
                            @endforeach
                            
                            <div class="text-center mt-4">
                                {!! $activities->appends(request()->all())->links('pagination::bootstrap-4') !!}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada aktivitas</h5>
                            <p class="text-muted">Aktivitas sistem akan muncul disini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
