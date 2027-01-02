-- ============================================================================
-- ICA Edu Skills — Accounts Employability Test Seed SQL (cPanel / phpMyAdmin Ready)
-- Source: Google Sheet "Accounts Employbility Test" (5 Tabs = 5 Question Sets)
-- Summary: 1 Test, 5 Question Sets (SET A: 20, SET B: 20, SET C: 20, AD SET 1: 10, AD SET 2: 10), 80 Questions, 320 Answer Options
-- Generated: 2026-12-31 07:24:25
-- ============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- ----------------------------------------------------------------------------
-- TEST: Accounts Employability Test (80 Questions / 5 Question Sets)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_tests` (`title`, `slug`, `description`, `instructions`, `total_marks`, `total_time_limit`, `pass_marks`, `negative_marks_per_question`, `randomize_questions`, `prevent_copy_paste`, `prevent_right_click`, `prevent_dev_tools`, `status`, `created_at`, `updated_at`) VALUES ('Accounts Employability Test', 'accounts-employability-test', '80-question Accounts Employability Test across 5 structured sets (SET A, SET B, SET C, AD SET 1, AD SET 2) covering Accounting, Ratios, BRS, TallyPrime, GST Compliance, TDS, Payroll (PF/ESI), Income Tax & Practical Self-Assessment.', '<p>1. This assessment contains <strong>80 multiple-choice questions</strong> organized into <strong>5 Question Sets</strong> (1 mark each, total 80 marks).</p><p>2. <strong>SET A, SET B &amp; SET C</strong> evaluate practical accounting, TallyPrime, GST, TDS and financial analysis scenarios; <strong>AD SET 1 &amp; AD SET 2</strong> assess hands-on job readiness.</p><p>3. Total duration is <strong>60 minutes</strong> with no negative marking. Use the Question Set tabs above to switch sets anytime before submitting.</p>', 80.00, 60, 40.00, 0.00, 0, 1, 1, 1, 'active', NOW(), NOW());
SET @test_id = LAST_INSERT_ID();

INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'SET A', 'Financial Accounting, Ratios, BRS, GST ITC, TDS, Rectification & Cash Flow Scenarios (Q1–Q20)', 16, 1, NOW(), NOW());
SET @set_id_1 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'SET B', 'TallyPrime Vouchers & Reconciliation, GST Returns, E-Invoicing, E-Way Bill, TDS, PF/ESI & Edit Log (Q1–Q20)', 16, 2, NOW(), NOW());
SET @set_id_2 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'SET C', 'TallyPrime Masters & Payroll, Excel Lookups, Financial Analysis, Tax Regime & Internal Controls (Q1–Q20)', 16, 3, NOW(), NOW());
SET @set_id_3 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'AD SET 1', 'Practical Readiness Self-Assessment: BRS, GST Entries, Company Setup, Returns, TDS & Finalisation (Q1–Q10)', 6, 4, NOW(), NOW());
SET @set_id_4 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'AD SET 2', 'Practical Readiness Self-Assessment: Payroll, Inventory, GSTR-2A/2B, ITR, Ratios & Cost Centres (Q1–Q10)', 6, 5, NOW(), NOW());
SET @set_id_5 = LAST_INSERT_ID();

-- ----------------------------------------------------------------------------
-- QUESTION SET 1: SET A (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A company has current assets of Rs 6,00,000, which include inventory of Rs 2,40,000 and prepaid expenses of Rs 20,000. Current liabilities are Rs 3,00,000. What is the quick ratio?', 'mcq', 1.00, 0.00, NULL, 'Quick assets leave out inventory and prepaid expenses: 6,00,000 - 2,40,000 - 20,000 = Rs 3,40,000. Divided by 3,00,000 this is 1.13. The current ratio is 2.00, and 1.20 comes from forgetting the prepaid expenses.', 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '1.20 : 1', 0, 1, NOW(), NOW()),
    (@q_id, '1.13 : 1', 1, 2, NOW(), NOW()),
    (@q_id, '0.80 : 1', 0, 3, NOW(), NOW()),
    (@q_id, '2.00 : 1', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Sales are Rs 6,25,000. Opening stock is Rs 80,000, purchases Rs 5,20,000, purchase returns Rs 20,000, carriage inwards Rs 10,000 and closing stock Rs 90,000. What is the gross profit ratio?', 'mcq', 1.00, 0.00, NULL, 'Cost of goods sold = 80,000 + 5,20,000 - 20,000 + 10,000 - 90,000 = Rs 5,00,000. Gross profit is Rs 1,25,000, which is 20% of sales. 25% is the profit measured on cost.', 2, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '20%', 1, 1, NOW(), NOW()),
    (@q_id, '16.8%', 0, 2, NOW(), NOW()),
    (@q_id, '25%', 0, 3, NOW(), NOW()),
    (@q_id, '21.6%', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Credit sales for the year are Rs 36,50,000. Debtors were Rs 4,00,000 at the start and Rs 5,00,000 at the end. Using average debtors and 365 days, how long do customers take to pay?', 'mcq', 1.00, 0.00, NULL, 'Average debtors are Rs 4,50,000. 4,50,000 / 36,50,000 x 365 = 45 days. Using only closing debtors gives 50 days, and about 8 is the debtors turnover in times, not days.', 3, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '8 days', 0, 1, NOW(), NOW()),
    (@q_id, '45 days', 1, 2, NOW(), NOW()),
    (@q_id, '40 days', 0, 3, NOW(), NOW()),
    (@q_id, '50 days', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'The cash book shows a bank balance of Rs 50,000. Cheques issued but not presented are Rs 12,000, cheques deposited but not cleared are Rs 8,000, and bank charges of Rs 500 are not yet in the cash book. What balance does the bank statement show?', 'mcq', 1.00, 0.00, NULL, '50,000 + 12,000 - 8,000 - 500 = Rs 53,500. Unpresented cheques are still in the bank balance, while uncleared deposits and bank charges reduce it. Leaving out the charges gives Rs 54,000.', 4, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 54,500', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 46,500', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 54,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 53,500', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Sales grew from Rs 40,00,000 to Rs 50,00,000. Gross profit grew from Rs 12,00,000 to Rs 13,00,000. What do these figures show?', 'mcq', 1.00, 0.00, NULL, 'The margin was 12/40 = 30% and is now 13/50 = 26%. Cost of sales rose from Rs 28,00,000 to Rs 37,00,000, about 32%, which is faster than the 25% growth in sales.', 5, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Gross profit rose, but the margin fell from 30% to 26%', 1, 1, NOW(), NOW()),
    (@q_id, 'The margin stayed at 30% and only the sales volume increased', 0, 2, NOW(), NOW()),
    (@q_id, 'Gross profit and margin both rose because sales grew by 25%', 0, 3, NOW(), NOW()),
    (@q_id, 'Gross profit fell because the cost of sales rose faster', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A trader buys 100 units at Rs 50 and then 200 units at Rs 60. He sells 220 units. What is the closing stock value under FIFO?', 'mcq', 1.00, 0.00, NULL, '80 units remain. Under FIFO the oldest units are sold first, so the 80 units left are from the Rs 60 lot: 80 x 60 = Rs 4,800. Rs 4,533 is the weighted average value and Rs 4,000 is the LIFO value.', 6, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 4,533', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 4,400', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 4,800', 1, 3, NOW(), NOW()),
    (@q_id, 'Rs 4,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Profit before adjustments is Rs 3,00,000. Outstanding salary is Rs 15,000, prepaid insurance is Rs 6,000 and depreciation is Rs 24,000. None of these are recorded yet. What is the adjusted profit?', 'mcq', 1.00, 0.00, NULL, '3,00,000 - 15,000 + 6,000 - 24,000 = Rs 2,67,000. Prepaid insurance belongs to the next year, so it is added back. Deducting it by mistake gives Rs 2,55,000.', 7, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 2,67,000', 1, 1, NOW(), NOW()),
    (@q_id, 'Rs 2,55,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 2,91,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 2,61,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Your purchase register shows input tax credit of Rs 90,000. GSTR-2B shows Rs 84,000, which includes Rs 4,000 on an invoice you have not recorded in the books. How much credit in your books is missing from GSTR-2B?', 'mcq', 1.00, 0.00, NULL, 'Credit that appears in both is 84,000 - 4,000 = Rs 80,000. So 90,000 - 80,000 = Rs 10,000 in the books is missing from GSTR-2B. The net gap of Rs 6,000 hides two separate differences.', 8, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 4,000', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 6,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 14,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 10,000', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Net profit is Rs 2,00,000 after depreciation of Rs 30,000. During the year debtors increased by Rs 25,000 and creditors increased by Rs 15,000. What is the cash flow from operations before tax adjustments?', 'mcq', 1.00, 0.00, NULL, '2,00,000 + 30,000 - 25,000 + 15,000 = Rs 2,20,000. Depreciation is a non-cash charge. A rise in debtors holds back cash, and a rise in creditors keeps cash in the business.', 9, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 1,60,000', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 1,90,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 2,20,000', 1, 3, NOW(), NOW()),
    (@q_id, 'Rs 2,40,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A company has share capital of Rs 10,00,000, reserves of Rs 5,00,000, a long-term loan of Rs 9,00,000 and trade creditors of Rs 3,00,000. What is its debt to equity ratio, taking long-term debt only?', 'mcq', 1.00, 0.00, NULL, 'Equity is share capital plus reserves: Rs 15,00,000. 9,00,000 / 15,00,000 = 0.60. Leaving out the reserves gives 0.90, and adding trade creditors to debt gives 0.80.', 10, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '0.90 : 1', 0, 1, NOW(), NOW()),
    (@q_id, '0.80 : 1', 0, 2, NOW(), NOW()),
    (@q_id, '1.67 : 1', 0, 3, NOW(), NOW()),
    (@q_id, '0.60 : 1', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A cost centre report shows Branch A with income of Rs 5,00,000 and expenses of Rs 4,10,000, and Branch B with income of Rs 3,00,000 and expenses of Rs 2,25,000. Which branch earns more profit per rupee of income?', 'mcq', 1.00, 0.00, NULL, 'Branch A earns 90,000 / 5,00,000 = 18%. Branch B earns 75,000 / 3,00,000 = 25%. Branch A has the larger total profit, but the question asks about profit per rupee of income.', 11, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Branch A, because its income is Rs 2,00,000 higher than Branch B', 0, 1, NOW(), NOW()),
    (@q_id, 'Branch B, with a margin of 25% against 18% for Branch A', 1, 2, NOW(), NOW()),
    (@q_id, 'Both are equal, because each branch covers all of its own expenses', 0, 3, NOW(), NOW()),
    (@q_id, 'Branch A, with a profit of Rs 90,000 against Rs 75,000 for Branch B', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A machine costs Rs 2,00,000 and is depreciated at 10% a year on the written down value method. What is its book value after 3 full years?', 'mcq', 1.00, 0.00, NULL, '2,00,000 x 0.9 x 0.9 x 0.9 = Rs 1,45,800. The straight line method would give Rs 1,40,000. Rs 1,62,000 is the value after 2 years and Rs 1,31,220 is after 4 years.', 12, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 1,62,000', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 1,31,220', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 1,45,800', 1, 3, NOW(), NOW()),
    (@q_id, 'Rs 1,40,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'The trial balance did not agree, so the difference was put in the Suspense Account. You then find that the sales book total was undercast by Rs 9,000. Which entry corrects this?', 'mcq', 1.00, 0.00, NULL, 'Sales was credited with Rs 9,000 less than it should be, so Sales needs a credit. Customer accounts are posted from individual invoices, not from the total, so they are already right. The other side is Suspense.', 13, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit Suspense, credit Sales Rs 9,000', 1, 1, NOW(), NOW()),
    (@q_id, 'Debit Suspense, credit Debtors Rs 9,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Debit Sales, credit Suspense Rs 9,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Debtors, credit Sales Rs 9,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Repairs of Rs 12,000 paid for a machine were debited to the Machinery Account. Which entry corrects this?', 'mcq', 1.00, 0.00, NULL, 'This is an error of principle: a revenue expense was treated as an asset. The amount is moved from Machinery to Repairs. The trial balance still agreed, so Suspense is not used, and the cash side was already correct.', 14, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit Machinery, credit Repairs Rs 12,000', 0, 1, NOW(), NOW()),
    (@q_id, 'Debit Suspense, credit Machinery Rs 12,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Debit Repairs, credit Cash Rs 12,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Repairs, credit Machinery Rs 12,000', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Output tax for the month is CGST Rs 40,000 and SGST Rs 40,000. Input tax credit is IGST Rs 50,000, CGST Rs 10,000 and SGST Rs 10,000. If the IGST credit is split in the best way, what is the lowest cash payment?', 'mcq', 1.00, 0.00, NULL, 'Total output tax is Rs 80,000 and total credit is Rs 70,000. For example, use Rs 30,000 of IGST credit against CGST and Rs 20,000 against SGST. Then only Rs 10,000 of SGST is paid in cash. A poor split leaves CGST credit unused and costs Rs 20,000.', 15, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 10,000', 1, 1, NOW(), NOW()),
    (@q_id, 'Rs 60,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 20,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 30,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A registered dealer in Kolkata sells goods worth Rs 1,00,000 to a buyer in Patna and delivers them there. The GST rate is 18%. What tax goes on the invoice?', 'mcq', 1.00, 0.00, NULL, 'The supplier is in West Bengal and the place of supply is Bihar, so this is an inter-state supply and IGST applies at the full 18%. CGST and SGST apply when both are in the same state.', 16, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'IGST Rs 9,000 and CGST Rs 9,000', 0, 1, NOW(), NOW()),
    (@q_id, 'IGST Rs 18,000', 1, 2, NOW(), NOW()),
    (@q_id, 'CGST Rs 9,000 and SGST Rs 9,000', 0, 3, NOW(), NOW()),
    (@q_id, 'SGST Rs 18,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A company receives a bill from a resident CA firm for Rs 80,000 plus GST of Rs 14,400, shown separately. TDS on professional fees is 10%. How much TDS is deducted and how much is paid to the firm?', 'mcq', 1.00, 0.00, NULL, 'When GST is shown separately, TDS is calculated on the fee without GST: 10% of 80,000 = Rs 8,000. Payment = 94,400 - 8,000 = Rs 86,400. The yearly limit of Rs 50,000 for professional fees has been crossed.', 17, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'TDS Rs 9,440, payment Rs 84,960', 0, 1, NOW(), NOW()),
    (@q_id, 'TDS Rs 1,600, payment Rs 92,800', 0, 2, NOW(), NOW()),
    (@q_id, 'TDS Rs 8,000, payment Rs 86,400', 1, 3, NOW(), NOW()),
    (@q_id, 'TDS Rs 8,000, payment Rs 72,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A company pays an individual contractor Rs 25,000 per bill. Four bills were paid this year without TDS. The fifth bill of Rs 25,000 has now come. The limits are Rs 30,000 for one bill and Rs 1,00,000 for the year. What should be done?', 'mcq', 1.00, 0.00, NULL, 'Four bills add up to exactly Rs 1,00,000, which does not cross the yearly limit. The fifth takes the total to Rs 1,25,000, so TDS applies on the full amount for the year. The rate is 1% for an individual or HUF contractor.', 18, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Deduct 1% on the fifth bill only, which is Rs 250', 0, 1, NOW(), NOW()),
    (@q_id, 'Deduct 2% on Rs 1,25,000, which is Rs 2,500', 0, 2, NOW(), NOW()),
    (@q_id, 'Deduct nothing, as no single bill is above Rs 30,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Deduct 1% on Rs 1,25,000, which is Rs 1,250', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A machine bought for Rs 1,00,000 has accumulated depreciation of Rs 64,000. It is sold for Rs 30,000. What is the result of the sale?', 'mcq', 1.00, 0.00, NULL, 'Book value is 1,00,000 - 64,000 = Rs 36,000. Sale value is Rs 30,000, so there is a loss of Rs 6,000. Comparing the sale value with the original cost would wrongly show a loss of Rs 70,000.', 19, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Profit of Rs 6,000', 0, 1, NOW(), NOW()),
    (@q_id, 'Loss of Rs 70,000', 0, 2, NOW(), NOW()),
    (@q_id, 'Loss of Rs 6,000', 1, 3, NOW(), NOW()),
    (@q_id, 'Profit of Rs 30,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Amit owed Rs 20,500. He paid by cheque for Rs 20,000 and was allowed a discount of Rs 500. The cheque has now bounced. Which entry should be passed?', 'mcq', 1.00, 0.00, NULL, 'The payment failed, so Amit owes the full Rs 20,500 again. The discount was given only for payment, so it is also cancelled. It is not a bad debt just because one cheque bounced.', 20, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit Amit Rs 20,000, credit Bank Rs 20,000, with no change in the discount', 0, 1, NOW(), NOW()),
    (@q_id, 'Debit Bank Rs 20,000, debit Discount Allowed Rs 500, credit Amit Rs 20,500', 0, 2, NOW(), NOW()),
    (@q_id, 'Debit Bad Debts Rs 20,500, credit Amit Rs 20,500 for the full amount he owed', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Amit Rs 20,500, credit Bank Rs 20,000, credit Discount Allowed Rs 500', 1, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- QUESTION SET 2: SET B (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A shop makes card sales of Rs 50,000, already recorded as Card Receivable. The bank deducts charges of Rs 500 plus GST of Rs 90 and credits Rs 49,410. The shop can claim the GST. Which entry records the settlement?', 'mcq', 1.00, 0.00, NULL, 'The full receivable of Rs 50,000 is closed. The bank\'s fee is an expense, and the GST on it is input tax credit. Leaving Rs 590 open would show money that the bank will never pay.', 21, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit Bank 49,410; credit Card Receivable 49,410 and leave the balance open', 0, 1, NOW(), NOW()),
    (@q_id, 'Debit Bank 49,410, Bank Charges 500 and Input GST 90; credit Card Receivable 50,000', 1, 2, NOW(), NOW()),
    (@q_id, 'Debit Bank 49,410 and Discount Allowed 590; credit Card Receivable 50,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Bank 50,000; credit Card Receivable 49,410, Bank Charges 500 and Input GST 90', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'In TallyPrime a customer has paid an invoice of Rs 40,000, but the Bills Receivable report still shows it as pending. The receipt was saved with the reference type On Account. How do you fix it?', 'mcq', 1.00, 0.00, NULL, 'On Account means the money was received but not matched to any bill. Changing the reference to Agst Ref and choosing the invoice clears it from the report. A second receipt would record the same money twice.', 22, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Delete the sales invoice and enter it again as paid', 0, 1, NOW(), NOW()),
    (@q_id, 'Write off the pending Rs 40,000 with a journal voucher', 0, 2, NOW(), NOW()),
    (@q_id, 'Alter the receipt and link it to the invoice using Agst Ref', 1, 3, NOW(), NOW()),
    (@q_id, 'Enter a second receipt for Rs 40,000 using New Ref', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A stock item in TallyPrime shows a negative closing quantity after a sales entry, although the goods are in the godown. What is the most likely cause?', 'mcq', 1.00, 0.00, NULL, 'Negative stock means that more was sold in the books than was brought in up to that date. Tax rates, prices and ledger groups do not change the quantity.', 23, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The purchase was not entered, or has a later date', 1, 1, NOW(), NOW()),
    (@q_id, 'The selling price was lower than the purchase price', 0, 2, NOW(), NOW()),
    (@q_id, 'The customer was created under the wrong ledger group', 0, 3, NOW(), NOW()),
    (@q_id, 'The wrong GST rate was set in the stock item master', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Debtors are Rs 2,10,000. Bad debts of Rs 10,000 are still to be written off, and a 5% provision for doubtful debts is needed. The existing provision is Rs 6,000. What is the total charge to the Profit and Loss Account?', 'mcq', 1.00, 0.00, NULL, 'Debtors after the write-off are Rs 2,00,000, so the new provision is Rs 10,000. Charge = bad debts 10,000 + new provision 10,000 - old provision 6,000 = Rs 14,000. Taking 5% before the write-off gives Rs 14,500.', 24, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 14,500', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 14,000', 1, 2, NOW(), NOW()),
    (@q_id, 'Rs 4,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 20,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A business files its GST returns every month. By which date of the next month is GSTR-3B normally due?', 'mcq', 1.00, 0.00, NULL, 'Monthly GSTR-3B is due by the 20th of the next month. The 11th is the due date for monthly GSTR-1, and the 7th is for depositing TDS. The government sometimes extends these dates.', 25, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '25th', 0, 1, NOW(), NOW()),
    (@q_id, '7th', 0, 2, NOW(), NOW()),
    (@q_id, '11th', 0, 3, NOW(), NOW()),
    (@q_id, '20th', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A private company deducts TDS on 18 December 2026. By when must it deposit the tax?', 'mcq', 1.00, 0.00, NULL, 'TDS deducted in a month is deposited by the 7th of the next month. The exception is tax deducted in March, which can be deposited by 30 April.', 26, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '31 January 2027', 0, 1, NOW(), NOW()),
    (@q_id, '7 January 2027', 1, 2, NOW(), NOW()),
    (@q_id, '15 January 2027', 0, 3, NOW(), NOW()),
    (@q_id, '31 December 2026', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Under the Income-tax Act, 2025, which form has replaced Form 24Q, the quarterly TDS statement for salary?', 'mcq', 1.00, 0.00, NULL, 'From Tax Year 2026-27, Form 138 replaces Form 24Q. Form 140 replaces Form 26Q, Form 130 replaces Form 16 and Form 168 replaces Form 26AS.', 27, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Form 140', 0, 1, NOW(), NOW()),
    (@q_id, 'Form 168', 0, 2, NOW(), NOW()),
    (@q_id, 'Form 130', 0, 3, NOW(), NOW()),
    (@q_id, 'Form 138', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A purchase invoice is in your books, but it does not appear in this month\'s GSTR-2B. How should you treat its input tax credit in GSTR-3B?', 'mcq', 1.00, 0.00, NULL, 'Credit can be taken only when the supplier has reported the invoice and it shows in your GSTR-2B. Ask the supplier to report it, and claim the credit in a later month within the time limit.', 28, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Claim it now and reverse it if there is a notice', 0, 1, NOW(), NOW()),
    (@q_id, 'Claim half now and the other half next month', 0, 2, NOW(), NOW()),
    (@q_id, 'Wait and claim it after it appears in GSTR-2B', 1, 3, NOW(), NOW()),
    (@q_id, 'Claim it in full, because you hold the invoice', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A dealer registered under the GST composition scheme sells goods to a customer. Which document should the dealer issue?', 'mcq', 1.00, 0.00, NULL, 'A composition dealer cannot charge GST to the customer, so a bill of supply is issued instead of a tax invoice. The dealer pays tax at the composition rate from its own pocket.', 29, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit note', 0, 1, NOW(), NOW()),
    (@q_id, 'Tax invoice', 0, 2, NOW(), NOW()),
    (@q_id, 'Delivery challan', 0, 3, NOW(), NOW()),
    (@q_id, 'Bill of supply', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A company with a yearly turnover of Rs 8 crore sells goods to a GST registered business. What must its invoice carry to be valid under the e-invoicing rules?', 'mcq', 1.00, 0.00, NULL, 'E-invoicing applies to B2B invoices when the turnover is above Rs 5 crore. The invoice is reported to the portal, which returns an Invoice Reference Number and a signed QR code.', 30, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A TDS certificate number and the seller\'s TAN on every page', 0, 1, NOW(), NOW()),
    (@q_id, 'An IRN and a signed QR code from the Invoice Registration Portal', 1, 2, NOW(), NOW()),
    (@q_id, 'A digital signature of the buyer and the buyer\'s bank details', 0, 3, NOW(), NOW()),
    (@q_id, 'A bill of supply number and a stamp from the GST department', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Goods worth Rs 1,18,000 including GST are being sent by truck from Kolkata to Ranchi. What must be generated before the truck leaves?', 'mcq', 1.00, 0.00, NULL, 'An e-way bill is needed for inter-state movement of goods when the consignment value is above Rs 50,000. GSTR-1 and GSTR-9 are returns filed later, and Form 130 is a salary TDS certificate.', 31, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'GSTR-1', 0, 1, NOW(), NOW()),
    (@q_id, 'GSTR-9', 0, 2, NOW(), NOW()),
    (@q_id, 'E-way bill', 1, 3, NOW(), NOW()),
    (@q_id, 'Form 130', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A business pays Rs 18,000 in cash to one supplier on a single day for office supplies. No exception applies. What happens when its taxable income is calculated?', 'mcq', 1.00, 0.00, NULL, 'When cash payments to one person in a day are above Rs 10,000, the whole expense is disallowed, not only the part above the limit. Payment by bank transfer or UPI would have kept the deduction.', 32, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The full Rs 18,000 is disallowed', 1, 1, NOW(), NOW()),
    (@q_id, 'Only Rs 8,000 is disallowed', 0, 2, NOW(), NOW()),
    (@q_id, 'Only Rs 10,000 is disallowed', 0, 3, NOW(), NOW()),
    (@q_id, 'The full Rs 18,000 is allowed', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'An employee has PF wages of Rs 40,000 a month. The employer limits PF to the statutory wage ceiling. What is the employee\'s PF contribution for November 2026?', 'mcq', 1.00, 0.00, NULL, 'The PF wage ceiling was raised from Rs 15,000 to Rs 25,000 in September 2026. 12% of 25,000 = Rs 3,000. Rs 1,800 is the old maximum, and Rs 2,083 is the part of the employer\'s share that goes to the pension scheme.', 33, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 2,083', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 1,800', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 3,000', 1, 3, NOW(), NOW()),
    (@q_id, 'Rs 4,800', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A new employee joins in December 2026 with wages of Rs 23,000 a month. The employer is covered by both PF and ESI. What applies to this employee?', 'mcq', 1.00, 0.00, NULL, 'The PF wage ceiling is Rs 25,000, so PF is compulsory. The general ESI wage limit is Rs 21,000, so a new employee at Rs 23,000 is outside it. The two limits are set separately.', 34, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'PF applies, ESI does not', 1, 1, NOW(), NOW()),
    (@q_id, 'Neither PF nor ESI applies', 0, 2, NOW(), NOW()),
    (@q_id, 'Both PF and ESI apply', 0, 3, NOW(), NOW()),
    (@q_id, 'ESI applies, PF does not', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'A private limited company keeps its books in accounting software. What must the software have under the Companies Act rules?', 'mcq', 1.00, 0.00, NULL, 'Since 1 April 2023, companies must use software that keeps an audit trail of each transaction, records the date of every edit and does not allow the trail to be switched off. TallyPrime Edit Log is made for this.', 35, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A backup file that is sent to the Registrar every month', 0, 1, NOW(), NOW()),
    (@q_id, 'An edit log that records every change and cannot be disabled', 1, 2, NOW(), NOW()),
    (@q_id, 'A password that is changed by the auditor every quarter', 0, 3, NOW(), NOW()),
    (@q_id, 'A print option that produces the ledgers on stamped paper', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'You have filed GSTR-1 for the month. Before filing GSTR-3B for the same month, you find one sales invoice that was left out. What is the correct step?', 'mcq', 1.00, 0.00, NULL, 'GSTR-1A lets you add or correct details after GSTR-1 is filed and before GSTR-3B is filed for the same period. A filed GSTR-1 cannot be uploaded again.', 36, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Add the invoice in GSTR-1A and then file GSTR-3B', 1, 1, NOW(), NOW()),
    (@q_id, 'Cancel the invoice and issue it again in the next month', 0, 2, NOW(), NOW()),
    (@q_id, 'File GSTR-3B without it and report it only in GSTR-9', 0, 3, NOW(), NOW()),
    (@q_id, 'Upload the full GSTR-1 again with the invoice added', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'In TallyPrime, which shortcut opens Go To, where you can search for a report or voucher by its name?', 'mcq', 1.00, 0.00, NULL, 'Alt+G opens Go To from any screen. Alt+C creates a master, Ctrl+A saves the current screen and Alt+K opens the Company menu.', 37, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Alt+K', 0, 1, NOW(), NOW()),
    (@q_id, 'Alt+G', 1, 2, NOW(), NOW()),
    (@q_id, 'Alt+C', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl+A', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'You want to turn on GST and Payroll for a company in TallyPrime. Which key opens the Company Features screen?', 'mcq', 1.00, 0.00, NULL, 'F11 opens Company Features, where GST, TDS, Payroll and cost centres are turned on. F12 opens the configuration of the current screen, F2 changes the date and F10 lists other vouchers.', 38, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F2', 0, 1, NOW(), NOW()),
    (@q_id, 'F12', 0, 2, NOW(), NOW()),
    (@q_id, 'F10', 0, 3, NOW(), NOW()),
    (@q_id, 'F11', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Cash of Rs 25,000 from the office is deposited in the company\'s bank account. Which TallyPrime voucher should you use?', 'mcq', 1.00, 0.00, NULL, 'A contra voucher records movement between cash and bank, or between two bank accounts. No outside party is involved, so it is not a payment or a receipt.', 39, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Journal (F7)', 0, 1, NOW(), NOW()),
    (@q_id, 'Payment (F5)', 0, 2, NOW(), NOW()),
    (@q_id, 'Contra (F4)', 1, 3, NOW(), NOW()),
    (@q_id, 'Receipt (F6)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Goods bought on credit are returned to the supplier. Which TallyPrime voucher reduces the amount payable to the supplier?', 'mcq', 1.00, 0.00, NULL, 'A debit note debits the supplier and so reduces the payable. A credit note is used for sales returns. Receipt Note and Rejection In are inventory vouchers and do not change the supplier\'s balance.', 40, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rejection In (Ctrl+F6)', 0, 1, NOW(), NOW()),
    (@q_id, 'Receipt Note (Alt+F9)', 0, 2, NOW(), NOW()),
    (@q_id, 'Credit Note (Alt+F6)', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Note (Alt+F5)', 1, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- QUESTION SET 3: SET C (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'You are creating a ledger named Input CGST in TallyPrime. Under which group should it be placed?', 'mcq', 1.00, 0.00, NULL, 'GST ledgers go under Duties & Taxes, so that TallyPrime can calculate the tax and include it in the GST reports. Input GST that can be claimed is not an expense.', 41, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Duties & Taxes', 1, 1, NOW(), NOW()),
    (@q_id, 'Sundry Creditors', 0, 2, NOW(), NOW()),
    (@q_id, 'Indirect Expenses', 0, 3, NOW(), NOW()),
    (@q_id, 'Direct Expenses', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In TallyPrime, which voucher records finished goods being made and uses up the raw materials listed in the Bill of Materials?', 'mcq', 1.00, 0.00, NULL, 'A Manufacturing Journal adds the finished item and reduces the components from the BOM. Physical Stock only corrects the counted quantity, and a Delivery Note records goods sent to a customer.', 42, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Purchase Order', 0, 1, NOW(), NOW()),
    (@q_id, 'Manufacturing Journal', 1, 2, NOW(), NOW()),
    (@q_id, 'Physical Stock', 0, 3, NOW(), NOW()),
    (@q_id, 'Delivery Note', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'TallyPrime shows 100 units of an item, but the godown count is 95. Which voucher is made for entering the counted quantity?', 'mcq', 1.00, 0.00, NULL, 'The Physical Stock voucher takes the quantity found in the count and sets the book stock to it. The reason for the 5 missing units should still be checked separately.', 43, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Physical Stock (Ctrl+F7)', 1, 1, NOW(), NOW()),
    (@q_id, 'Rejection Out (Ctrl+F5)', 0, 2, NOW(), NOW()),
    (@q_id, 'Delivery Note (Alt+F8)', 0, 3, NOW(), NOW()),
    (@q_id, 'Sales Order (Ctrl+F8)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'While doing bank reconciliation in TallyPrime, which date do you fill in to mark a cheque as cleared?', 'mcq', 1.00, 0.00, NULL, 'The Bank Date is the date on which the entry appears in the bank statement. Entries without a Bank Date stay in the list of amounts not reflected in the bank.', 44, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Due Date', 0, 1, NOW(), NOW()),
    (@q_id, 'Instrument Date', 0, 2, NOW(), NOW()),
    (@q_id, 'Voucher Date', 0, 3, NOW(), NOW()),
    (@q_id, 'Bank Date', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Your computer was replaced and you have a TallyPrime backup file. Which menu path brings the company data back?', 'mcq', 1.00, 0.00, NULL, 'Backup and Restore are both in the Data menu, opened with Alt+Y. Importing masters brings in only ledgers and items, not the full company data.', 45, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Alt+E (Export) > Current', 0, 1, NOW(), NOW()),
    (@q_id, 'Alt+O (Import) > Masters', 0, 2, NOW(), NOW()),
    (@q_id, 'Alt+Y (Data) > Restore', 1, 3, NOW(), NOW()),
    (@q_id, 'Alt+K (Company) > Create', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In TallyPrime Payroll, salary depends on the number of days each employee worked. Which voucher records those days before the salary is processed?', 'mcq', 1.00, 0.00, NULL, 'The Attendance voucher stores the days present or absent. The Payroll voucher then uses these days to calculate pay heads that depend on attendance.', 46, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Attendance voucher', 1, 1, NOW(), NOW()),
    (@q_id, 'Reversing Journal', 0, 2, NOW(), NOW()),
    (@q_id, 'Memorandum voucher', 0, 3, NOW(), NOW()),
    (@q_id, 'Contra voucher', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'You have an Excel list of 500 purchase invoices. What is the quickest way to highlight invoice numbers that were entered more than once?', 'mcq', 1.00, 0.00, NULL, 'Highlight Cells Rules > Duplicate Values under Conditional Formatting colours every repeated value. Data Validation controls new entries, and the other two only change display or printing.', 47, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Data Validation > Whole Number', 0, 1, NOW(), NOW()),
    (@q_id, 'Conditional Formatting > Duplicate Values', 1, 2, NOW(), NOW()),
    (@q_id, 'Format Cells > Accounting', 0, 3, NOW(), NOW()),
    (@q_id, 'Page Layout > Print Titles', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In Excel, supplier names are in B2:B100 and amounts are in D2:D100. Which formula gives the total purchases from Rao Traders?', 'mcq', 1.00, 0.00, NULL, 'SUMIFS takes the range to add first, then the range to check, then the condition. COUNTIFS would give the number of invoices, not the amount.', 48, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=SUMIFS(D2:D100,"Rao Traders",B2:B100)', 0, 1, NOW(), NOW()),
    (@q_id, '=COUNTIFS(B2:B100,"Rao Traders")', 0, 2, NOW(), NOW()),
    (@q_id, '=SUMIFS(D2:D100,B2:B100,"Rao Traders")', 1, 3, NOW(), NOW()),
    (@q_id, '=SUMIFS(B2:B100,D2:D100,"Rao Traders")', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A supplier bill of Rs 1,00,000 offers a 2% discount if paid in 10 days, otherwise it is due in 30 days. You have no spare cash, but can borrow at 12% a year. What is the best decision?', 'mcq', 1.00, 0.00, NULL, 'The discount saves Rs 2,000. Borrowing Rs 98,000 for 20 days at 12% costs about Rs 644, so the net saving is about Rs 1,356. The 12% is for a full year, while the 2% is earned for paying only 20 days early.', 49, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Borrow and pay on day 10, saving about Rs 1,356 after interest', 1, 1, NOW(), NOW()),
    (@q_id, 'Wait until day 30, because 12% interest is more than a 2% discount', 0, 2, NOW(), NOW()),
    (@q_id, 'Wait until day 30, because the interest would come to about Rs 2,000', 0, 3, NOW(), NOW()),
    (@q_id, 'Pay on day 20 and take half of the discount without borrowing', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In March a customer pays Rs 5,00,000 in advance for goods to be delivered in April. The manager wants to show it as this year\'s sales. What is the right decision?', 'mcq', 1.00, 0.00, NULL, 'Sales are recognised when the goods are supplied, not when cash is received. Until delivery the business owes the customer goods or a refund, so the advance is a liability. The cash must still be recorded in March.', 50, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Show it as sales in March because the cash has come in', 0, 1, NOW(), NOW()),
    (@q_id, 'Show it as a liability in March and as sales on delivery', 1, 2, NOW(), NOW()),
    (@q_id, 'Leave it out of the books until the goods are delivered', 0, 3, NOW(), NOW()),
    (@q_id, 'Show half as sales in March and the other half in April', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Closing stock cost Rs 1,20,000. Its net realisable value is now Rs 1,05,000. A similar lot would cost Rs 1,10,000 to buy today. Which value should be used in the balance sheet?', 'mcq', 1.00, 0.00, NULL, 'Inventory is valued at cost or net realisable value, whichever is lower. The expected loss of Rs 15,000 is recorded now, following the prudence concept. The average of cost and net realisable value is not used.', 51, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 1,10,000, because it is the price today', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 1,12,500, because it is the average value', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 1,20,000, because it was the price paid', 0, 3, NOW(), NOW()),
    (@q_id, 'Rs 1,05,000, because it is lower than cost', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A company\'s net profit rose by 20%, but its cash flow from operations is negative. Debtors rose by 60% and sales rose by 15%. Which conclusion is best supported?', 'mcq', 1.00, 0.00, NULL, 'Debtors grew four times as fast as sales, so much of the profit is still unpaid by customers. Old balances and credit terms should be checked. Longer credit would make the cash position worse.', 52, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Profit is not turning into cash, so collections need review', 1, 1, NOW(), NOW()),
    (@q_id, 'The company should give longer credit to increase its cash', 0, 2, NOW(), NOW()),
    (@q_id, 'The figures must be wrong, because profit and cash always match', 0, 3, NOW(), NOW()),
    (@q_id, 'The company is healthy, because higher profit means more cash', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A factory spends Rs 4,00,000 on a new engine that adds 5 years to a machine\'s life, and Rs 30,000 on repainting the factory walls. Which treatment is correct?', 'mcq', 1.00, 0.00, NULL, 'The engine gives benefit over several future years, so it is capital expenditure and is depreciated. Repainting only maintains the building in its present condition, so it is a revenue expense.', 53, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Expense both, because the machine is already owned', 0, 1, NOW(), NOW()),
    (@q_id, 'Capitalise both, because both relate to the factory', 0, 2, NOW(), NOW()),
    (@q_id, 'Capitalise the engine and expense the repainting', 1, 3, NOW(), NOW()),
    (@q_id, 'Expense the engine and capitalise the repainting', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'An employee has a salary of Rs 12,00,000 in Tax Year 2026-27, with no other income. She has no investments, home loan or HRA claim. Which tax regime is better for her?', 'mcq', 1.00, 0.00, NULL, 'In the new regime, the standard deduction of Rs 75,000 brings taxable income to Rs 11,25,000. This is within the Rs 12,00,000 rebate limit, so the tax is nil. The old regime allows only Rs 50,000 and she has no other deductions to claim.', 54, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'New regime, because her tax comes to nil after the rebate', 1, 1, NOW(), NOW()),
    (@q_id, 'Old regime, because 80C applies without investment', 0, 2, NOW(), NOW()),
    (@q_id, 'Either one, because the tax is the same in both', 0, 3, NOW(), NOW()),
    (@q_id, 'Old regime, because its standard deduction is higher', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In a small office, one accountant creates suppliers, approves their bills and makes the payments. Which change reduces the risk of fraud the most?', 'mcq', 1.00, 0.00, NULL, 'One person controlling all three steps can create a false supplier and pay it without being noticed. Splitting the tasks means a second person sees each payment. The other steps improve order but do not add a check.', 55, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Ask the accountant to keep neater vouchers', 0, 1, NOW(), NOW()),
    (@q_id, 'Give the three tasks to different people', 1, 2, NOW(), NOW()),
    (@q_id, 'Move all supplier payments to one fixed day', 0, 3, NOW(), NOW()),
    (@q_id, 'Print the supplier ledger every month for the file', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A supplier says you owe Rs 1,45,000. Your books show Rs 1,30,000. The supplier says an invoice of Rs 15,000 is missing from your books. What is the strongest proof before you record it?', 'mcq', 1.00, 0.00, NULL, 'Matching the invoice with your own order and goods receipt proves that you ordered and received the goods. The statement, the email and the call all come from the supplier, so they only repeat the claim.', 56, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A supplier statement that shows a balance of Rs 1,45,000', 0, 1, NOW(), NOW()),
    (@q_id, 'An email from the supplier asking for quick payment', 0, 2, NOW(), NOW()),
    (@q_id, 'A phone call in which the supplier confirms the amount', 0, 3, NOW(), NOW()),
    (@q_id, 'The invoice matched with the purchase order and goods receipt', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A customer has filed a case against a company for Rs 10,00,000. The lawyer says a loss is possible but not probable. How should it be treated in the year-end accounts?', 'mcq', 1.00, 0.00, NULL, 'This is a contingent liability. A provision is made only when a loss is probable and can be estimated. When it is possible but not probable, it is disclosed in the notes so that readers know the risk.', 57, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Leave it out completely until the court gives its order', 0, 1, NOW(), NOW()),
    (@q_id, 'Make a full provision of Rs 10,00,000 in the accounts', 0, 2, NOW(), NOW()),
    (@q_id, 'Disclose it in the notes, without making a provision', 1, 3, NOW(), NOW()),
    (@q_id, 'Make a provision of Rs 5,00,000 as a middle estimate', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A delivery van loses most of its value in the early years, and its repair cost rises as it gets older. Which depreciation method suits it better, and why?', 'mcq', 1.00, 0.00, NULL, 'WDV charges more depreciation at the start, when repairs are low, and less later, when repairs are high. This keeps the total yearly cost more even. Straight line charges the same amount every year, and WDV does not reach zero.', 58, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Straight line, as the depreciation rises together with the repair cost', 0, 1, NOW(), NOW()),
    (@q_id, 'Straight line, as it charges the largest amount in the first year of use', 0, 2, NOW(), NOW()),
    (@q_id, 'Written down value, as it brings the book value to zero in the last year', 0, 3, NOW(), NOW()),
    (@q_id, 'Written down value, as higher early depreciation balances later repairs', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Company P has a current ratio of 3 : 1, but 70% of its current assets is slow-moving stock. Company Q has a current ratio of 1.5 : 1, and only 10% of its current assets is stock. Which one can pay its short-term dues more easily?', 'mcq', 1.00, 0.00, NULL, 'Without stock, P has 3 x 30% = 0.90 for each rupee owed and Q has 1.5 x 90% = 1.35. P would have to sell slow-moving stock to pay its dues, so its higher current ratio is misleading.', 59, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Company P, because its current ratio is twice that of Company Q', 0, 1, NOW(), NOW()),
    (@q_id, 'Both are equal, because each has a current ratio above 1', 0, 2, NOW(), NOW()),
    (@q_id, 'Company Q, because it has 1.35 of non-stock assets per rupee owed', 1, 3, NOW(), NOW()),
    (@q_id, 'Company P, because stock can always be sold at its full cost', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A small wholesaler sells mostly to GST registered shops that claim input tax credit. She is thinking of joining the composition scheme. What is the best advice?', 'mcq', 1.00, 0.00, NULL, 'A composition dealer cannot charge GST or pass on credit, so registered buyers may move to a regular supplier. The scheme suits sellers whose customers are mostly final consumers.', 60, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Join it, because her buyers would get a higher tax credit', 0, 1, NOW(), NOW()),
    (@q_id, 'Avoid it, because her buyers would get no input tax credit', 1, 2, NOW(), NOW()),
    (@q_id, 'Join it, because she could still charge GST on her invoices', 0, 3, NOW(), NOW()),
    (@q_id, 'Avoid it, because the scheme is only open to companies', 0, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- QUESTION SET 4: AD SET 1 (10 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'At month end the bank statement does not match the bank balance in Tally. Can you do the bank reconciliation and find the difference?', 'mcq', 1.00, 0.00, NULL, NULL, 61, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'A sales invoice with GST comes in. Can you record the sales entry with CGST and SGST correctly in Tally?', 'mcq', 1.00, 0.00, NULL, NULL, 62, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Can you create a new company in TallyPrime and set up its groups and ledgers?', 'mcq', 1.00, 0.00, NULL, NULL, 63, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Your firm has to file GSTR-1 and GSTR-3B this month. Can you prepare and file the GST returns?', 'mcq', 1.00, 0.00, NULL, NULL, 64, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'A vendor bill crosses the TDS limit. Can you calculate the TDS, deduct it and pass the entry?', 'mcq', 1.00, 0.00, NULL, NULL, 65, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'At year end, can you prepare the Profit and Loss account and Balance Sheet from the trial balance?', 'mcq', 1.00, 0.00, NULL, NULL, 66, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Can you pass journal entries using the debit and credit rules of double-entry?', 'mcq', 1.00, 0.00, NULL, NULL, 67, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'A machine was bought three years ago. Can you calculate its depreciation and pass the entry?', 'mcq', 1.00, 0.00, NULL, NULL, 68, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Can you compute income tax on a salary, including the Chapter VI-A deductions?', 'mcq', 1.00, 0.00, NULL, NULL, 69, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Can you maintain the ledgers, post entries and prepare a trial balance?', 'mcq', 1.00, 0.00, NULL, NULL, 70, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- QUESTION SET 5: AD SET 2 (10 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you process payroll in Tally with PF and generate salary slips?', 'mcq', 1.00, 0.00, NULL, NULL, 71, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you manage stock in Tally: stock items, godowns and valuation?', 'mcq', 1.00, 0.00, NULL, NULL, 72, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you reconcile the purchase register with GSTR-2A and 2B to claim the correct input tax credit?', 'mcq', 1.00, 0.00, NULL, NULL, 73, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you file an individual\'s income tax return (ITR) on the e-filing portal?', 'mcq', 1.00, 0.00, NULL, NULL, 74, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you compute GST on an invoice and decide between CGST plus SGST and IGST?', 'mcq', 1.00, 0.00, NULL, NULL, 75, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'At year end, can you pass the adjusting entries for outstanding, prepaid and depreciation?', 'mcq', 1.00, 0.00, NULL, NULL, 76, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'When the trial balance does not tally, can you find and rectify the errors?', 'mcq', 1.00, 0.00, NULL, NULL, 77, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you record UPI, card and other digital transactions and reconcile them in the books?', 'mcq', 1.00, 0.00, NULL, NULL, 78, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you read and analyse a company\'s financial statements using basic ratios?', 'mcq', 1.00, 0.00, NULL, NULL, 79, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Can you set up cost centres and cost categories in Tally to track department-wise expenses?', 'mcq', 1.00, 0.00, NULL, NULL, 80, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'I can do it easily, on my own', 1, 1, NOW(), NOW()),
    (@q_id, 'I can do it with some help', 0, 2, NOW(), NOW()),
    (@q_id, 'I am not able to do it yet', 0, 3, NOW(), NOW()),
    (@q_id, 'I need to learn this from scratch', 0, 4, NOW(), NOW());

COMMIT;
