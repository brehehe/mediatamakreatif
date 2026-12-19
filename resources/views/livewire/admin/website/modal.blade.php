<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pemesanan </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Detail Pesanan
                    @foreach ($pesanan as $item)
                        <table>
                            <tbody>
                                <tr>
                                    <td> Nama Depan&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ $item->nama_depan }} </td>
                                </tr>
                                <tr>
                                    <td> Nama Belakang&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ $item->nama_belakang }} </td>
                                </tr>
                                <tr>
                                    <td> Email&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ $item->email }} </td>
                                </tr>
                                <tr>
                                    <td> Alamat&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ $item->alamat }} </td>
                                </tr>
                                <tr>
                                    <td> Nomor Whatsapp&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ $item->no_hp }} </td>
                                </tr>
                                <tr>
                                    <td> Provinsi&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ ucwords(strtolower($item->provinsi)) }} </td>
                                </tr>
                                <tr>
                                    <td> Kota&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ ucwords(strtolower($item->kota)) }} </td>
                                </tr>
                                <tr>
                                    <td> Kecamatan&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ ucwords(strtolower($item->kecamatan)) }} </td>
                                </tr>
                                <tr>
                                    <td> Kelurahan&nbsp;&nbsp; </td>
                                    <td> : </td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;{{ ucwords(strtolower($item->kelurahan)) }} </td>
                                </tr>
                                <tr>
                                    <td> Detail Pesanaan&nbsp;&nbsp;</td>
                                    <td> : </td>
                                    @foreach ($detailpesanan->where('id', $item->priceweb_id) as $result)
                                        <td> &nbsp;&nbsp;&nbsp;&nbsp;<b>{{ $result->nama_paket }} - {{ currency_IDR($result->harga) }}</b> </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
