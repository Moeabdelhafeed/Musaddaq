<?php

namespace App\Helpers;

use Carbon\Carbon;

class EfawateerApiResponse
{
    /**
     * Success response for PostPaid Bill Pull (BILPULRS)
     */
    public static function billPullSuccess(array $bill, string $guid, int $sdrCode)
    {
        return response()->json([
            'MFEP' => [
                'MsgHeader' => [
                    'TmStp' => Carbon::now()->toIso8601String(),
                    'GUID' => $guid,
                    'TrsInf' => [
                        'SdrCode' => $sdrCode,
                        'ResTyp'  => 'BILPULRS',
                    ],
                    'Result' => [
                        'ErrorCode' => 0,
                        'ErrorDesc' => 'Success',
                        'Severity'  => 'Info',
                    ],
                ],
                'MsgBody' => [
                    'RecCount' => 1,
                    'BillRec' => [
                        [
                            'Result' => [
                                'ErrorCode' => 0,
                                'ErrorDesc' => 'Success',
                                'Severity'  => 'Info',
                            ],
                            'AcctInfo' => [
                                'BillingNo' => $bill['billing_no'],
                                'BillNo'    => $bill['bill_no'],
                            ],
                            'BillStatus' => $bill['status'], // BillNew, BillPaid, etc
                            'DueAmount' => number_format($bill['amount'], 3, '.', ''),
                            'IssueDate' => $bill['issue_date'],
                            'DueDate'   => $bill['due_date'],
                            'ServiceType' => $bill['service_type'],
                            'BillType' => 'OneTime',
                            'OpenDate' => $bill['issue_date'], // Optional: use issue date
                            ...(!is_null($bill['expiry_date']) ? ['ExpiryDate' => $bill['expiry_date']] : []),
                            'PmtConst' => [
                                'AllowPart' => false,
                                'Lower' => number_format($bill['amount'], 3, '.', ''),
                                'Upper' => number_format($bill['amount'], 3, '.', ''),
                            ],
                            'AdditionalInfo' => [
                                'CustName' => $bill['customer_name'] ?? '',
                                'FreeText' => $bill['free_text'] ?? '',
                            ],

                        ]
                    ]
                ]
            ]
        ], 200, [
            'Content-Type' => 'application/json'
        ]);
    }

    /**
     * Error response for PostPaid Bill Pull (BILPULRS)
     */
    public static function billPullError(string $guid, int $sdrCode, int $errorCode, string $errorDesc)
    {
        return response()->json([
            'MFEP' => [
                'MsgHeader' => [
                    'TmStp' => Carbon::now()->toIso8601String(),
                    'GUID' => $guid,
                    'TrsInf' => [
                        'SdrCode' => $sdrCode,
                        'ResTyp'  => 'BILPULRS',
                    ],
                    'Result' => [
                        'ErrorCode' => $errorCode,
                        'ErrorDesc' => $errorDesc,
                        'Severity'  => 'Error',
                    ],
                ],
                'MsgBody' => [
                    'RecCount' => 0,
                    'BillRec' => []
                ]
            ]
        ], 200, [
            'Content-Type' => 'application/json'
        ]);
    }

    public static function billerReceivePaymentNotificationSuccess(
        string $guid,
        int $sdrCode,
        string $joebppsTrx,
        ?string $processDate = null,
        ?string $stmtDate = null
    ) {
        return response()->json([
            'MFEP' => [
                'MsgHeader' => [
                    'TmStp' => Carbon::now()->toIso8601String(),
                    'GUID'  => $guid,
                    'TrsInf' => [
                        'SdrCode' => $sdrCode,
                        'ResTyp'  => 'BLRPMTNTFRS',
                    ],
                    'Result' => [
                        'ErrorCode' => 0,
                        'ErrorDesc' => 'Success',
                        'Severity'  => 'Info',
                    ],
                ],
                'MsgBody' => [
                    'Transactions' => [
                        'TrxInf' => [
                            'JOEBPPSTrx'  => $joebppsTrx,
                            'ProcessDate' => $processDate ?? Carbon::now()->toIso8601String(),
                            'STMTDate'    => $stmtDate ?? Carbon::now()->toDateString(),
                            'Result' => [
                                'ErrorCode' => 0,
                                'ErrorDesc' => 'Success',
                                'Severity'  => 'Info',
                            ],
                        ],
                    ],
                ],
            ]
        ], 200, [
            'Content-Type' => 'application/json'
        ]);
    }
}
