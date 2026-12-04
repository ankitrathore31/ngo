@extends('home.layout.MasterLayout')
@Section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <section class="snb">
                <style>
                    .snb {
                        padding: 48px 0;
                        background: #000000;
                    }

                    .snb__head {
                        text-align: center;
                        margin-bottom: 32px;
                    }

                    .snb__head h3 {
                        font-weight: 700;
                        margin: 0 0 6px;
                        color: #ffffff;
                    }

                    .snb__head p {
                        margin: 0;
                        color: #6b7785;
                    }

                    .snb__card {
                        background: #000000;
                        border-radius: 12px;
                        overflow: hidden;
                        height: 100%;
                        border: 1px solid #e3e8ef;
                        border-top: 4px solid #ffffff;
                        box-shadow: 0 2px 10px rgba(31, 45, 61, .06);
                    }

                    .snb__bar {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 6px;
                        padding: 14px 18px;
                        border-bottom: 1px solid #eef1f5;
                    }

                    .snb__date {
                        font-weight: 600;
                        color: #ffffff;
                    }

                    .snb__session {
                        font-size: 12px;
                        background: #e8f5ee;
                        color: #ffffff;
                        padding: 3px 10px;
                        border-radius: 20px;
                    }

                    .snb__table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 0;
                    }

                    .snb__table th {
                        font-size: 12px;
                        text-transform: uppercase;
                        letter-spacing: .04em;
                        color: #ffffff;
                        background: #000000;
                        padding: 10px 18px;
                        text-align: left;
                        font-weight: 600;
                    }

                    .snb__table td {
                        padding: 11px 18px;
                        border-top: 1px solid #f0f2f6;
                        color: #ffffff;
                        vertical-align: top;
                    }

                    .snb__table .num {
                        text-align: right;
                        white-space: nowrap;
                    }

                    .snb__table .sn {
                        width: 40px;
                        color: #ffffff;
                    }

                    .snb__rate {
                        color: #b45309;
                        font-weight: 600;
                    }

                    .snb__remark {
                        display: block;
                        font-size: 12px;
                        color: #ffffff;
                    }

                    .snb__note {
                        padding: 12px 18px;
                        font-size: 13px;
                        color: #ffffff;
                        background: #000000;
                        border-top: 1px solid #eef1f5;
                    }

                    @media (max-width: 575px) {

                        .snb__table th,
                        .snb__table td,
                        .snb__bar,
                        .snb__note {
                            padding-left: 12px;
                            padding-right: 12px;
                        }
                    }
                </style>

                <div class="container">
                    <div class="snb__head">
                        <h3>Stock Notice Board</h3>
                        {{-- <p>Materials we currently need</p> --}}
                    </div>

                    <div class="row">
                        @foreach ($stockNotices as $notice)
                            <div class="col-lg-12 mb-4">
                                <div class="snb__card">
                                    <div class="snb__bar">
                                        <span class="snb__date">Notice Date: {{ $notice->notice_date->format('d M Y') }}</span>
                                        {{-- <span class="snb__session">Session {{ $notice->session }}</span> --}}
                                    </div>

                                    <div class="table-responsive">
                                        <table class="snb__table">
                                            <thead>
                                                <tr>
                                                    <th class="sn">Sr.No.</th>
                                                    <th>Material</th>
                                                    @if ($notice->show_quantity)
                                                        <th class="num">Quantity</th>
                                                    @endif
                                                    @if ($notice->show_quantity)
                                                        <th class="num">Unit</th>
                                                    @endif
                                                    @if ($notice->show_rate)
                                                        <th class="num">Rate</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($notice->items as $item)
                                                    <tr>
                                                        <td class="sn">{{ $loop->iteration }}</td>
                                                        <td>
                                                            {{ $item->material_name }}
                                                            {{-- @if ($item->remark)
                                                                <span class="snb__remark">{{ $item->remark }}</span>
                                                            @endif --}}
                                                        </td>
                                                        @if ($notice->show_quantity)
                                                            <td class="num">{{ $item->quantity }}</td>
                                                        @endif
                                                        @if ($notice->show_quantity)
                                                            <td class="num">{{ $item->unit }}</td>
                                                        @endif
                                                        @if ($notice->show_rate)
                                                            <td class="num">
                                                                @if ($item->rate_label)
                                                                    <span class="snb__rate">{{ $item->rate }}</span>
                                                                @else
                                                                    &mdash;
                                                                @endif
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    @if ($notice->description)
                                        <div class="snb__note">Note: </br> {{ $notice->description }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
