@include('admin_panel.include.header_include')
<div class="main-wrapper">
    @include('admin_panel.include.navbar_include')
    @include('admin_panel.include.admin_sidebar_include')

    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <h4>Customer Recoveries</h4>
                    <h6>Track all recoveries from salesmen</h6>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            <strong>Success!</strong> {{ session('success') }}.
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table datanew">
                            <thead>
                                <tr>
                                    <th>Sno</th>
                                    <th>Pay-id</th>
                                    <th>Date</th>
                                    <th>Shop</th>
                                    <th>Name</th>
                                    <th>Area</th>
                                    <th>Salesman</th>
                                    <th>Amount Paid</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($Recoveries as $key => $recovery)
                                    <tr id="recovery-row-{{ $recovery->id }}">
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $recovery->id }}</td>
                                        <td>{{ $recovery->date }}</td>
                                        <td>{{ $recovery->ledger->Customer->shop_name ?? 'N/A' }}</td>
                                        <td>{{ $recovery->ledger->Customer->customer_name ?? 'N/A' }}</td>
                                        <td>{{ $recovery->ledger->Customer->area ?? 'N/A' }}</td>
                                        <td>{{ $recovery->salesman }}</td>
                                        <td class="amount_paid">{{ number_format($recovery->amount_paid, 0) }}</td>
                                        <td class="remarks">{{ $recovery->remarks }}</td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-primary text-white btn-edit-recovery"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editRecoveryModal"
                                                data-url="{{ route('customer_recovery.update', $recovery->id) }}"
                                                data-customer-id="{{ $recovery->ledger->customer_id ?? '' }}"
                                                data-salesman="{{ $recovery->salesman }}"
                                                data-amount="{{ $recovery->amount_paid }}"
                                                data-date="{{ $recovery->date }}"
                                                data-remarks="{{ $recovery->remarks }}">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Single shared Edit Modal for fast rendering --}}
<div class="modal fade" id="editRecoveryModal" tabindex="-1" aria-labelledby="editRecoveryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editRecoveryForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editRecoveryModalLabel">Edit Customer Recovery</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" id="edit_customer_id" class="form-select" required>
                            <option value="" disabled>Select Customer</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}">
                                    {{ $cust->customer_name }} ({{ $cust->shop_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salesman</label>
                        <select name="salesman" id="edit_salesman" class="form-select" required>
                            <option value="" disabled>Select Salesman</option>
                            @foreach($Salesmans as $saleman)
                                <option value="{{ $saleman->name }}">
                                    {{ $saleman->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Amount Paid</label>
                        <input type="number" name="base_amount" id="edit_base_amount" class="form-control" step="any" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adjustment Type</label>
                        <select name="adjust_type" id="edit_adjust_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="plus">Plus (+)</option>
                            <option value="minus">Minus (-)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adjustment Amount</label>
                        <input type="number" name="adjust_amount" id="edit_adjust_amount" class="form-control" min="0" step="any" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" id="edit_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" id="edit_remarks" class="form-control"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Recovery</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-edit-recovery');
        if (!btn) return;

        document.getElementById('editRecoveryForm').action = btn.dataset.url || '';
        document.getElementById('edit_customer_id').value = btn.dataset.customerId || '';
        document.getElementById('edit_salesman').value = btn.dataset.salesman || '';
        document.getElementById('edit_base_amount').value = btn.dataset.amount || '';
        document.getElementById('edit_adjust_type').value = '';
        document.getElementById('edit_adjust_amount').value = '';
        document.getElementById('edit_date').value = btn.dataset.date || '';
        document.getElementById('edit_remarks').value = btn.dataset.remarks || '';
    });
</script>

@include('admin_panel.include.footer_include')
