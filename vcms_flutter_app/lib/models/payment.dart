class Payment {
  final int id;
  final int clampingRecordId;
  final int? userId;
  final double amount;
  final String paymentMethod;
  final String status; // pending, completed, failed, refunded
  final String? referenceNumber;
  final String? paymongoId;
  final String? receipt;
  final String? receiptImage;
  final int? processedBy;
  final DateTime? paidAt;
  final DateTime createdAt;
  final DateTime updatedAt;

  Payment({
    required this.id,
    required this.clampingRecordId,
    this.userId,
    required this.amount,
    required this.paymentMethod,
    required this.status,
    this.referenceNumber,
    this.paymongoId,
    this.receipt,
    this.receiptImage,
    this.processedBy,
    this.paidAt,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Payment.fromJson(Map<String, dynamic> json) {
    return Payment(
      id: json['id'],
      clampingRecordId: json['clamping_record_id'],
      userId: json['user_id'],
      amount: (json['amount'] as num).toDouble(),
      paymentMethod: json['payment_method'],
      status: json['status'],
      referenceNumber: json['reference_number'],
      paymongoId: json['paymongo_id'],
      receipt: json['receipt'],
      receiptImage: json['receipt_image'],
      processedBy: json['processed_by'],
      paidAt: json['paid_at'] != null ? DateTime.parse(json['paid_at']) : null,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'clamping_record_id': clampingRecordId,
    'user_id': userId,
    'amount': amount,
    'payment_method': paymentMethod,
    'status': status,
    'reference_number': referenceNumber,
    'paymongo_id': paymongoId,
    'receipt': receipt,
    'receipt_image': receiptImage,
    'processed_by': processedBy,
    'paid_at': paidAt?.toIso8601String(),
    'created_at': createdAt.toIso8601String(),
    'updated_at': updatedAt.toIso8601String(),
  };
}
