-- ============================================================================
-- ICA Edu Skills — Employability Tests Seed SQL (cPanel / phpMyAdmin Ready)
-- Source: Google Sheet (Advance Excel: 100 Qs, SAP FICO: 20 Qs, Tally: 20 Qs, ZOHO: 20 Qs)
-- Total: 4 Tests, 5 Question Sets, 160 Questions, 640 Answer Options
-- Generated: 2026-12-30 11:11:02
-- ============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- Clean re-import for these 4 test slugs (cascades to question_sets, questions, answers)
DELETE FROM `employability_tests` WHERE `slug` IN ('advance-excel-employability-test', 'sap-fico-employability-test', 'tallyprime-employability-test', 'zoho-books-employability-test');

-- ----------------------------------------------------------------------------
-- TEST: Advance Excel Employability Test (100 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_tests` (`title`, `slug`, `description`, `instructions`, `total_marks`, `total_time_limit`, `pass_marks`, `negative_marks_per_question`, `randomize_questions`, `prevent_copy_paste`, `prevent_right_click`, `prevent_dev_tools`, `status`, `created_at`, `updated_at`) VALUES ('Advance Excel Employability Test', 'advance-excel-employability-test', 'Comprehensive 100-question practical employability test covering Excel Tables, Data Validation, Lookups (VLOOKUP/XLOOKUP/INDEX-MATCH), Financial Functions, What-If Analysis, Dynamic Arrays, Pivot Tables, Worksheet Protection, Mail Merge, Google Sheets, VBA, and Power Query/Pivot.', '<p>1. This assessment contains <strong>100 multiple-choice questions</strong> organized into 5 topic sections (1 mark each).</p><p>2. Total duration is <strong>60 minutes</strong> with no negative marking.</p><p>3. Use the section filter tabs above the questions if you wish to navigate by topic, and ensure you submit before the countdown ends.</p>', 100.00, 60, 50.00, 0.00, 0, 1, 1, 1, 'active', NOW(), NOW());
SET @test_id = LAST_INSERT_ID();

INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'Tables, Data Tools & Formatting', 'Excel Tables, Data Validation, Text to Columns, Conditional Formatting and Custom Formats (Q1–Q20)', 12, 1, NOW(), NOW());
SET @set_id_1 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'References, Lookups & Logic', 'Cell references, VLOOKUP, XLOOKUP, INDEX/MATCH, OFFSET, IF/IFS and COUNTIFS (Q21–Q45)', 15, 2, NOW(), NOW());
SET @set_id_2 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'Text, Dates, Financial & What-If', 'TRIM/LEFT, DATEDIF/NETWORKDAYS, PMT/FV/IRR/NPV/SLN, Goal Seek, Scenario Manager & Solver (Q46–Q60)', 10, 3, NOW(), NOW());
SET @set_id_3 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'Filtering, Dynamic Arrays & Pivot Tables', 'AutoFilter, Sort, SUBTOTAL, UNIQUE/FILTER/SORT, Pivot Tables, Slicers, Timelines & GETPIVOTDATA (Q61–Q80)', 12, 4, NOW(), NOW());
SET @set_id_4 = LAST_INSERT_ID();
INSERT INTO `employability_question_sets` (`employability_test_id`, `title`, `description`, `set_time_limit`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, 'Protection, Mail Merge, Sheets & BI', 'Sheet/Workbook protection, Word Mail Merge, Google Sheets, VBA, Power Query, Power Pivot & Formula Errors (Q81–Q100)', 11, 5, NOW(), NOW());
SET @set_id_5 = LAST_INSERT_ID();

INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which keyboard shortcut converts a selected data range into an Excel Table?', 'mcq', 1.00, 0.00, NULL, 'Ctrl + T opens the Create Table dialog. Ctrl + D fills down, Ctrl + B applies bold and Ctrl + K inserts a hyperlink.', 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Ctrl + T', 1, 1, NOW(), NOW()),
    (@q_id, 'Ctrl + K', 0, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + B', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl + D', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which practice is recommended when designing a data table in Excel?', 'mcq', 1.00, 0.00, NULL, 'A clean, flat structure lets sorting, filtering, Pivot Tables and lookups work correctly. Merged cells and blank rows break these tools.', 2, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Leave a blank row after every 10 records', 0, 1, NOW(), NOW()),
    (@q_id, 'Store several values in one cell separated by commas', 0, 2, NOW(), NOW()),
    (@q_id, 'One header row, one type of data per column and no blank rows', 1, 3, NOW(), NOW()),
    (@q_id, 'Merge header cells across columns for a cleaner look', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Data Validation is available under which ribbon tab?', 'mcq', 1.00, 0.00, NULL, 'Data Validation sits in the Data Tools group of the Data tab.', 3, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Data', 1, 1, NOW(), NOW()),
    (@q_id, 'Home', 0, 2, NOW(), NOW()),
    (@q_id, 'Review', 0, 3, NOW(), NOW()),
    (@q_id, 'Formulas', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'To create a drop-down list in a cell using Data Validation, which option do you choose in the Allow box?', 'mcq', 1.00, 0.00, NULL, 'Choosing List lets you type the items or point to a range, and Excel shows them as a drop-down in the cell.', 4, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Whole number', 0, 1, NOW(), NOW()),
    (@q_id, 'List', 1, 2, NOW(), NOW()),
    (@q_id, 'Any value', 0, 3, NOW(), NOW()),
    (@q_id, 'Custom', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'In an Excel Table named Sales, which formula correctly adds up the Amount column?', 'mcq', 1.00, 0.00, NULL, 'Tables use structured references in the form TableName[ColumnName], which expand automatically as rows are added.', 5, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=SUM(Sales.Amount)', 0, 1, NOW(), NOW()),
    (@q_id, '=SUM([Sales]Amount)', 0, 2, NOW(), NOW()),
    (@q_id, '=SUM(Sales[Amount])', 1, 3, NOW(), NOW()),
    (@q_id, '=SUM(Sales!Amount)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which feature fills a column by recognising a pattern from your example, such as pulling first names out of full names?', 'mcq', 1.00, 0.00, NULL, 'Flash Fill (Ctrl + E) detects the pattern from one or two typed examples and fills the rest. It is available from Excel 2013 onwards.', 6, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'AutoSum', 0, 1, NOW(), NOW()),
    (@q_id, 'Consolidate', 0, 2, NOW(), NOW()),
    (@q_id, 'Flash Fill', 1, 3, NOW(), NOW()),
    (@q_id, 'Goal Seek', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A column has values like "Kolkata-700001". Which tool splits them into separate city and PIN code columns using the hyphen?', 'mcq', 1.00, 0.00, NULL, 'Text to Columns (Data tab) splits text by a delimiter such as a hyphen, comma or space, or by fixed width.', 7, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Merge & Center', 0, 1, NOW(), NOW()),
    (@q_id, 'Text to Columns', 1, 2, NOW(), NOW()),
    (@q_id, 'Data Validation', 0, 3, NOW(), NOW()),
    (@q_id, 'Wrap Text', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Where is the Remove Duplicates command located?', 'mcq', 1.00, 0.00, NULL, 'Remove Duplicates is in Data > Data Tools. It is also on the Table Design tab when a cell inside a Table is selected.', 8, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Home tab, Editing group', 0, 1, NOW(), NOW()),
    (@q_id, 'Insert tab, Tables group', 0, 2, NOW(), NOW()),
    (@q_id, 'Review tab, Protect group', 0, 3, NOW(), NOW()),
    (@q_id, 'Data tab, Data Tools group', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'When does a Data Validation Input Message appear?', 'mcq', 1.00, 0.00, NULL, 'The Input Message is a guidance note shown when the cell is selected. The Error Alert is what appears after an invalid entry.', 9, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'When the user selects the validated cell', 1, 1, NOW(), NOW()),
    (@q_id, 'Only after invalid data is entered', 0, 2, NOW(), NOW()),
    (@q_id, 'When the workbook is opened', 0, 3, NOW(), NOW()),
    (@q_id, 'When the sheet is protected', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'What is a key advantage of an Excel Table over a normal cell range?', 'mcq', 1.00, 0.00, NULL, 'Tables auto-expand, carry calculated columns down, keep banded formatting and give structured references for cleaner formulas.', 10, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Formulas and formatting extend automatically to new rows', 1, 1, NOW(), NOW()),
    (@q_id, 'Tables are limited to 1,000 rows', 0, 2, NOW(), NOW()),
    (@q_id, 'Tables do not allow formulas', 0, 3, NOW(), NOW()),
    (@q_id, 'Tables cannot be sorted or filtered', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which custom number format displays the number 5 as 005?', 'mcq', 1.00, 0.00, NULL, 'Each 0 is a digit placeholder that forces a digit to show, so 000 pads numbers to three digits with leading zeros.', 11, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '000', 1, 1, NOW(), NOW()),
    (@q_id, '###', 0, 2, NOW(), NOW()),
    (@q_id, '0.00', 0, 3, NOW(), NOW()),
    (@q_id, '#,##0', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'A custom number format can have up to four sections separated by semicolons. What is their order?', 'mcq', 1.00, 0.00, NULL, 'For example, 0.00;[Red]-0.00;"Nil";@ formats positive numbers, negative numbers, zeros and text separately.', 12, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Negative; Positive; Zero; Text', 0, 1, NOW(), NOW()),
    (@q_id, 'Text; Zero; Positive; Negative', 0, 2, NOW(), NOW()),
    (@q_id, 'Zero; Positive; Negative; Text', 0, 3, NOW(), NOW()),
    (@q_id, 'Positive; Negative; Zero; Text', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which shortcut opens the Format Cells dialog box?', 'mcq', 1.00, 0.00, NULL, 'Ctrl + 1 opens Format Cells. Ctrl + 2 toggles bold, Ctrl + 9 hides rows and Alt + F1 inserts a chart.', 13, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Ctrl + 1', 1, 1, NOW(), NOW()),
    (@q_id, 'Alt + F1', 0, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + 2', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl + 9', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'How does Excel store dates internally?', 'mcq', 1.00, 0.00, NULL, 'In the default 1900 date system, 1 January 1900 is serial number 1 and every day adds 1. That is why one date can be subtracted from another.', 14, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'As hidden formulas', 0, 1, NOW(), NOW()),
    (@q_id, 'As TRUE/FALSE values', 0, 2, NOW(), NOW()),
    (@q_id, 'As text strings', 0, 3, NOW(), NOW()),
    (@q_id, 'As serial numbers', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which Conditional Formatting option highlights the 10 highest values in a range?', 'mcq', 1.00, 0.00, NULL, 'Top/Bottom Rules can highlight the top or bottom N items or percent, and values above or below average.', 15, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Highlight Cells Rules > Text that Contains', 0, 1, NOW(), NOW()),
    (@q_id, 'Data Bars > Gradient Fill', 0, 2, NOW(), NOW()),
    (@q_id, 'Clear Rules > Clear Rules from Entire Sheet', 0, 3, NOW(), NOW()),
    (@q_id, 'Top/Bottom Rules > Top 10 Items', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'You want to highlight the whole row in A2:F100 wherever column C says "Pending". Which formula should the Conditional Formatting rule use?', 'mcq', 1.00, 0.00, NULL, 'Locking the column ($C) keeps every cell in the row checking column C, while the relative row (2) lets the rule move down row by row.', 16, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=C$2="Pending"', 0, 1, NOW(), NOW()),
    (@q_id, '=$C2="Pending"', 1, 2, NOW(), NOW()),
    (@q_id, '=C2="Pending"', 0, 3, NOW(), NOW()),
    (@q_id, '=$C$2="Pending"', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which Conditional Formatting type shows a bar inside each cell whose length reflects the cell\'s value?', 'mcq', 1.00, 0.00, NULL, 'Data Bars draw in-cell bars. Sparklines are separate mini charts from the Insert tab, not a Conditional Formatting type.', 17, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Icon Sets', 0, 1, NOW(), NOW()),
    (@q_id, 'Sparklines', 0, 2, NOW(), NOW()),
    (@q_id, 'Data Bars', 1, 3, NOW(), NOW()),
    (@q_id, 'Color Scales', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which custom number format displays 1500000 as 1,500 (in thousands)?', 'mcq', 1.00, 0.00, NULL, 'A trailing comma after the digit placeholders scales the number down by 1,000 for display, without changing the stored value.', 18, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '#,##0,', 1, 1, NOW(), NOW()),
    (@q_id, '0%', 0, 2, NOW(), NOW()),
    (@q_id, '#,##0K', 0, 3, NOW(), NOW()),
    (@q_id, '#,##0.00', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'Which option highlights duplicate entries in a column without deleting them?', 'mcq', 1.00, 0.00, NULL, 'Remove Duplicates deletes rows. The Duplicate Values rule only colours them so you can review first.', 19, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Home > Conditional Formatting > Highlight Cells Rules > Duplicate Values', 1, 1, NOW(), NOW()),
    (@q_id, 'Review > Track Changes', 0, 2, NOW(), NOW()),
    (@q_id, 'Formulas > Error Checking', 0, 3, NOW(), NOW()),
    (@q_id, 'Data > Remove Duplicates', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_1, 'What happens when you double-click the Format Painter button?', 'mcq', 1.00, 0.00, NULL, 'A single click applies the format once. A double-click keeps Format Painter on until you press Esc or click it again.', 20, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'It applies the format to every sheet in the workbook', 0, 1, NOW(), NOW()),
    (@q_id, 'It copies only values, not formats', 0, 2, NOW(), NOW()),
    (@q_id, 'It stays active so you can apply the format to several places until you press Esc', 1, 3, NOW(), NOW()),
    (@q_id, 'It removes all formatting from the selection', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What type of reference is $A$1?', 'mcq', 1.00, 0.00, NULL, 'Both the column and the row are locked with $, so the reference does not change when the formula is copied.', 21, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Circular reference', 0, 1, NOW(), NOW()),
    (@q_id, 'Absolute reference', 1, 2, NOW(), NOW()),
    (@q_id, 'Relative reference', 0, 3, NOW(), NOW()),
    (@q_id, 'Mixed reference', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What type of reference is A$1?', 'mcq', 1.00, 0.00, NULL, 'The $ sits before the row number, so the row stays fixed while the column can change when the formula is copied across.', 22, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Absolute reference', 0, 1, NOW(), NOW()),
    (@q_id, 'Mixed reference with the column locked', 0, 2, NOW(), NOW()),
    (@q_id, 'Mixed reference with the row locked', 1, 3, NOW(), NOW()),
    (@q_id, 'Relative reference', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'While editing a formula in Excel for Windows, which key cycles a cell reference through its absolute, mixed and relative forms?', 'mcq', 1.00, 0.00, NULL, 'F4 cycles A1 to $A$1, A$1, $A1 and back to A1. F2 edits a cell, F9 recalculates and F5 opens Go To.', 23, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F9', 0, 1, NOW(), NOW()),
    (@q_id, 'F5', 0, 2, NOW(), NOW()),
    (@q_id, 'F2', 0, 3, NOW(), NOW()),
    (@q_id, 'F4', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Cell D2 contains =B2*C2. If you copy it down to D3, what formula will D3 contain?', 'mcq', 1.00, 0.00, NULL, 'Relative references shift by the same offset as the copy, so moving one row down changes row 2 to row 3.', 24, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=B2*C2', 0, 1, NOW(), NOW()),
    (@q_id, '=B3*C3', 1, 2, NOW(), NOW()),
    (@q_id, '=C3*D3', 0, 3, NOW(), NOW()),
    (@q_id, '=B3*C2', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Cell C1 contains =A1*$B$1. What formula appears when it is copied to C5?', 'mcq', 1.00, 0.00, NULL, 'A1 is relative and moves to A5, while $B$1 is absolute and stays fixed. This is the standard way to apply one rate, such as a GST percentage, to many rows.', 25, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=A1*$B$1', 0, 1, NOW(), NOW()),
    (@q_id, '=A5*B5', 0, 2, NOW(), NOW()),
    (@q_id, '=A5*$B$1', 1, 3, NOW(), NOW()),
    (@q_id, '=A5*$B$5', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Sheets Jan, Feb and Mar sit side by side. Which formula adds cell B2 across all three sheets?', 'mcq', 1.00, 0.00, NULL, 'This is a 3D reference. It includes every sheet placed between Jan and Mar in the tab order.', 26, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=SUM(Jan:Mar!B2)', 1, 1, NOW(), NOW()),
    (@q_id, '=SUM(B2:Jan:Mar)', 0, 2, NOW(), NOW()),
    (@q_id, '=SUM(Jan-Mar!B2)', 0, 3, NOW(), NOW()),
    (@q_id, '=SUM(Jan!B2:Mar!B2)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which shortcut opens the Name Manager?', 'mcq', 1.00, 0.00, NULL, 'Ctrl + F3 opens Name Manager. Shift + F3 opens Insert Function, F3 opens Paste Name and Ctrl + N creates a new workbook.', 27, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F3', 0, 1, NOW(), NOW()),
    (@q_id, 'Ctrl + N', 0, 2, NOW(), NOW()),
    (@q_id, 'Shift + F3', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl + F3', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which of these is NOT a valid name for a named range?', 'mcq', 1.00, 0.00, NULL, 'A name must start with a letter, an underscore or a backslash. It cannot contain spaces or look like a cell reference.', 28, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '2024Sales', 1, 1, NOW(), NOW()),
    (@q_id, '_Total', 0, 2, NOW(), NOW()),
    (@q_id, 'Sales_2024', 0, 3, NOW(), NOW()),
    (@q_id, 'TaxRate', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'When does a circular reference occur?', 'mcq', 1.00, 0.00, NULL, 'Example: entering =SUM(A1:A10) in cell A10. Excel warns you because the result depends on itself.', 29, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'When a lookup returns #N/A', 0, 1, NOW(), NOW()),
    (@q_id, 'When a formula uses absolute references', 0, 2, NOW(), NOW()),
    (@q_id, 'When a formula refers to another worksheet', 0, 3, NOW(), NOW()),
    (@q_id, 'When a formula refers to its own cell, directly or through other formulas', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which formula correctly refers to cell C5 on a sheet named Q1 Data?', 'mcq', 1.00, 0.00, NULL, 'Sheet names that contain spaces or special characters must be wrapped in single quotes, followed by an exclamation mark.', 30, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=\'Q1 Data\'!C5', 1, 1, NOW(), NOW()),
    (@q_id, '=Q1 Data!C5', 0, 2, NOW(), NOW()),
    (@q_id, '=[Q1 Data]C5', 0, 3, NOW(), NOW()),
    (@q_id, '="Q1 Data"!C5', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'In VLOOKUP, what does FALSE (or 0) as the fourth argument mean?', 'mcq', 1.00, 0.00, NULL, 'FALSE forces an exact match. If the argument is left out, VLOOKUP defaults to TRUE (approximate match), a common cause of wrong results.', 31, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Case-sensitive match', 0, 1, NOW(), NOW()),
    (@q_id, 'Return the last match', 0, 2, NOW(), NOW()),
    (@q_id, 'Exact match', 1, 3, NOW(), NOW()),
    (@q_id, 'Approximate match', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What is the main limitation of VLOOKUP?', 'mcq', 1.00, 0.00, NULL, 'This is why INDEX with MATCH, or XLOOKUP, is preferred when the result column sits to the left of the lookup column.', 32, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'It works only within the same worksheet', 0, 1, NOW(), NOW()),
    (@q_id, 'It works only with numbers', 0, 2, NOW(), NOW()),
    (@q_id, 'The lookup value must be in the first column of the table, so it cannot return values from columns to its left', 1, 3, NOW(), NOW()),
    (@q_id, 'It cannot perform an exact match', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which function returns the position of a value within a range?', 'mcq', 1.00, 0.00, NULL, '=MATCH("Kolkata",A2:A20,0) returns the relative position of Kolkata in the list, for example 4.', 33, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'INDEX', 0, 1, NOW(), NOW()),
    (@q_id, 'MATCH', 1, 2, NOW(), NOW()),
    (@q_id, 'OFFSET', 0, 3, NOW(), NOW()),
    (@q_id, 'CHOOSE', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What does =INDEX(A1:C5,3,2) return?', 'mcq', 1.00, 0.00, NULL, 'INDEX picks the 3rd row and 2nd column of A1:C5, which is cell B3.', 34, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The value in cell B3', 1, 1, NOW(), NOW()),
    (@q_id, 'The value in cell C3', 0, 2, NOW(), NOW()),
    (@q_id, 'The value in cell B2', 0, 3, NOW(), NOW()),
    (@q_id, 'The value in cell C2', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What is the default match mode of XLOOKUP?', 'mcq', 1.00, 0.00, NULL, 'Unlike VLOOKUP, XLOOKUP matches exactly by default. XLOOKUP is available in Excel 2021, Excel 2024 and Microsoft 365, not in Excel 2019 or earlier.', 35, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Approximate match, next smaller item', 0, 1, NOW(), NOW()),
    (@q_id, 'Exact match', 1, 2, NOW(), NOW()),
    (@q_id, 'Wildcard match', 0, 3, NOW(), NOW()),
    (@q_id, 'Approximate match, next larger item', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which XLOOKUP argument lets you show text such as "Not Found" instead of the #N/A error?', 'mcq', 1.00, 0.00, NULL, 'Syntax: =XLOOKUP(lookup_value, lookup_array, return_array, [if_not_found], [match_mode], [search_mode]).', 36, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'return_array', 0, 1, NOW(), NOW()),
    (@q_id, 'search_mode', 0, 2, NOW(), NOW()),
    (@q_id, 'if_not_found', 1, 3, NOW(), NOW()),
    (@q_id, 'match_mode', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'How does HLOOKUP search for a value?', 'mcq', 1.00, 0.00, NULL, 'The H stands for horizontal. HLOOKUP is the row-wise counterpart of VLOOKUP.', 37, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Across the top row of a table, returning a value from a specified row below', 1, 1, NOW(), NOW()),
    (@q_id, 'From the last row upwards', 0, 2, NOW(), NOW()),
    (@q_id, 'Only within the bottom row of the table', 0, 3, NOW(), NOW()),
    (@q_id, 'Down the first column, returning a value from a column to the right', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Cell B2 contains 500. What does =INDIRECT("B"&2) return?', 'mcq', 1.00, 0.00, NULL, 'INDIRECT turns the text "B2" into a live reference and returns that cell\'s value. It is useful for dynamic sheet or cell references.', 38, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The text B2', 0, 1, NOW(), NOW()),
    (@q_id, '#REF!', 0, 2, NOW(), NOW()),
    (@q_id, '500', 1, 3, NOW(), NOW()),
    (@q_id, '2', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'When VLOOKUP is used with approximate match (TRUE), what must be true of the lookup column?', 'mcq', 1.00, 0.00, NULL, 'Approximate match is used for slabs such as tax or commission brackets. It returns wrong results if the first column is not sorted in ascending order.', 39, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'It must be sorted in ascending order', 1, 1, NOW(), NOW()),
    (@q_id, 'It must be sorted in descending order', 0, 2, NOW(), NOW()),
    (@q_id, 'It must not contain any numbers', 0, 3, NOW(), NOW()),
    (@q_id, 'It must contain only text', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which function returns a reference that is a given number of rows and columns away from a starting cell?', 'mcq', 1.00, 0.00, NULL, '=OFFSET(A1,2,3) refers to D3, two rows down and three columns to the right of A1. It is often used to build dynamic ranges.', 40, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'ADDRESS', 0, 1, NOW(), NOW()),
    (@q_id, 'INDIRECT', 0, 2, NOW(), NOW()),
    (@q_id, 'TRANSPOSE', 0, 3, NOW(), NOW()),
    (@q_id, 'OFFSET', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'If A1 contains 40, what does =IF(A1>=40,"Pass","Fail") return?', 'mcq', 1.00, 0.00, NULL, '40 is greater than or equal to 40, so the condition is TRUE and IF returns the first result.', 41, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Fail', 0, 1, NOW(), NOW()),
    (@q_id, 'Pass', 1, 2, NOW(), NOW()),
    (@q_id, 'TRUE', 0, 3, NOW(), NOW()),
    (@q_id, '#VALUE!', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What does =AND(5>3, 2>4) return?', 'mcq', 1.00, 0.00, NULL, 'AND returns TRUE only when every condition is TRUE. Here 2>4 is FALSE, so the result is FALSE.', 42, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '1', 0, 1, NOW(), NOW()),
    (@q_id, 'FALSE', 1, 2, NOW(), NOW()),
    (@q_id, 'TRUE', 0, 3, NOW(), NOW()),
    (@q_id, '#VALUE!', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'Which function tests several conditions in order and returns the result for the first TRUE condition, without nesting multiple IFs?', 'mcq', 1.00, 0.00, NULL, '=IFS(A1>=90,"A",A1>=75,"B",TRUE,"C") replaces a nested IF. IFS is available in Excel 2019 and later, including Microsoft 365.', 43, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'SUMIFS', 0, 1, NOW(), NOW()),
    (@q_id, 'IFERROR', 0, 2, NOW(), NOW()),
    (@q_id, 'COUNTIF', 0, 3, NOW(), NOW()),
    (@q_id, 'IFS', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What does =IFERROR(VLOOKUP(E2,A:B,2,FALSE),"Not found") do?', 'mcq', 1.00, 0.00, NULL, 'IFERROR returns its second argument whenever the first one returns any error, such as #N/A, #VALUE! or #DIV/0!.', 44, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Colours the cell red when there is an error', 0, 1, NOW(), NOW()),
    (@q_id, 'Fixes the VLOOKUP so it never misses a match', 0, 2, NOW(), NOW()),
    (@q_id, 'Shows "Not found" only if E2 is blank', 0, 3, NOW(), NOW()),
    (@q_id, 'Shows "Not found" if the VLOOKUP results in any error', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_2, 'What does =COUNTIFS(A:A,"East",B:B,">500") count?', 'mcq', 1.00, 0.00, NULL, 'COUNTIFS applies all criteria together (AND logic). SUMIFS and AVERAGEIFS follow the same pattern.', 45, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The total of column B for East', 0, 1, NOW(), NOW()),
    (@q_id, 'Rows where column A is East OR column B is greater than 500', 0, 2, NOW(), NOW()),
    (@q_id, 'Rows where column A is East AND column B is greater than 500', 1, 3, NOW(), NOW()),
    (@q_id, 'All rows where column A is East', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'What does =LEFT("Kolkata",3) return?', 'mcq', 1.00, 0.00, NULL, 'LEFT returns the given number of characters from the start of the text. RIGHT works from the end and MID from any position.', 46, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'olk', 0, 1, NOW(), NOW()),
    (@q_id, 'ata', 0, 2, NOW(), NOW()),
    (@q_id, 'Kol', 1, 3, NOW(), NOW()),
    (@q_id, 'Kolkata', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Which function removes extra spaces from text, leaving only single spaces between words?', 'mcq', 1.00, 0.00, NULL, 'TRIM strips leading, trailing and repeated spaces. CLEAN removes non-printable characters and PROPER changes capitalisation.', 47, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'PROPER', 0, 1, NOW(), NOW()),
    (@q_id, 'SUBSTITUTE', 0, 2, NOW(), NOW()),
    (@q_id, 'CLEAN', 0, 3, NOW(), NOW()),
    (@q_id, 'TRIM', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'What does =DATEDIF(A1,B1,"Y") calculate?', 'mcq', 1.00, 0.00, NULL, 'DATEDIF accepts units such as "Y" (years), "M" (months) and "D" (days), and is commonly used for age and tenure. Excel does not suggest it while you type, but it works when typed in full.', 48, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The year of the date in A1', 0, 1, NOW(), NOW()),
    (@q_id, 'The date one year after A1', 0, 2, NOW(), NOW()),
    (@q_id, 'The number of days between the two dates', 0, 3, NOW(), NOW()),
    (@q_id, 'The number of complete years between the two dates', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'What does =NETWORKDAYS(start_date, end_date) return?', 'mcq', 1.00, 0.00, NULL, 'For a different weekend pattern, such as a Sunday-only weekend, use NETWORKDAYS.INTL with a weekend code.', 49, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The number of complete weeks between the dates', 0, 1, NOW(), NOW()),
    (@q_id, 'The number of Sundays between the dates', 0, 2, NOW(), NOW()),
    (@q_id, 'The total calendar days including weekends', 0, 3, NOW(), NOW()),
    (@q_id, 'The number of working days, excluding Saturdays, Sundays and any listed holidays', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'A1 holds the date 15 August 2026. What does =TEXT(A1,"dd-mmm-yyyy") return?', 'mcq', 1.00, 0.00, NULL, 'TEXT converts a value to text in the format you give, and mmm shows the short month name. The result is text, so it can no longer be used directly in date calculations.', 50, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '2026-08-15', 0, 1, NOW(), NOW()),
    (@q_id, '15-08-2026', 0, 2, NOW(), NOW()),
    (@q_id, '15-Aug-2026', 1, 3, NOW(), NOW()),
    (@q_id, 'Aug-15-2026', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Which function calculates the monthly EMI of a loan?', 'mcq', 1.00, 0.00, NULL, 'PMT returns the fixed periodic payment for a loan, based on the interest rate, number of periods and loan amount.', 51, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'PMT', 1, 1, NOW(), NOW()),
    (@q_id, 'NPV', 0, 2, NOW(), NOW()),
    (@q_id, 'IRR', 0, 3, NOW(), NOW()),
    (@q_id, 'FV', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'For a loan at 12% annual interest repaid monthly, what should the rate argument in PMT be?', 'mcq', 1.00, 0.00, NULL, 'Rate and number of periods must use the same unit. For monthly payments, use the monthly rate (12%/12) and the number of months (years*12).', 52, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '12%/12', 1, 1, NOW(), NOW()),
    (@q_id, '12%', 0, 2, NOW(), NOW()),
    (@q_id, '12%*12', 0, 3, NOW(), NOW()),
    (@q_id, '12', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Why does =PMT(1%,60,500000) return a negative value?', 'mcq', 1.00, 0.00, NULL, 'Money received (the loan) is positive and money paid (the EMI) is negative. Put a minus sign before PMT, or before the loan amount, to show a positive EMI.', 53, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The loan amount must be typed as text', 0, 1, NOW(), NOW()),
    (@q_id, 'Excel\'s cash-flow sign convention treats the payment as money going out', 1, 2, NOW(), NOW()),
    (@q_id, 'The interest rate is too low', 0, 3, NOW(), NOW()),
    (@q_id, 'The formula contains an error', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'What does the FV function calculate?', 'mcq', 1.00, 0.00, NULL, 'For example, FV can show the maturity value of a monthly recurring deposit at a fixed rate.', 54, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The present value of future cash flows', 0, 1, NOW(), NOW()),
    (@q_id, 'The future value of an investment with regular payments and a constant interest rate', 1, 2, NOW(), NOW()),
    (@q_id, 'The depreciation of an asset', 0, 3, NOW(), NOW()),
    (@q_id, 'The interest portion of a single payment', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Which function returns the internal rate of return for a series of cash flows?', 'mcq', 1.00, 0.00, NULL, 'IRR finds the discount rate at which NPV becomes zero. For cash flows on irregular dates, use XIRR.', 55, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'RATE', 0, 1, NOW(), NOW()),
    (@q_id, 'IRR', 1, 2, NOW(), NOW()),
    (@q_id, 'PV', 0, 3, NOW(), NOW()),
    (@q_id, 'NPV', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'In Excel\'s NPV function, when is the first cash flow in the values range assumed to occur?', 'mcq', 1.00, 0.00, NULL, 'So an upfront investment made today should be added outside NPV, for example =NPV(rate,B2:B6)+B1.', 56, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'At the end of the first period', 1, 1, NOW(), NOW()),
    (@q_id, 'In the middle of the first period', 0, 2, NOW(), NOW()),
    (@q_id, 'At time zero (today)', 0, 3, NOW(), NOW()),
    (@q_id, 'At the end of the last period', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Which function calculates straight-line depreciation of an asset for one period?', 'mcq', 1.00, 0.00, NULL, 'SLN uses cost, salvage value and useful life. DB is fixed declining balance, DDB is double declining balance and SYD is sum-of-years\' digits.', 57, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'SLN', 1, 1, NOW(), NOW()),
    (@q_id, 'DDB', 0, 2, NOW(), NOW()),
    (@q_id, 'DB', 0, 3, NOW(), NOW()),
    (@q_id, 'SYD', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'What is Goal Seek used for?', 'mcq', 1.00, 0.00, NULL, 'Example: finding the loan amount that keeps the EMI at ₹15,000. Goal Seek is under Data > What-If Analysis.', 58, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Sorting data by multiple columns', 0, 1, NOW(), NOW()),
    (@q_id, 'Removing errors from formulas', 0, 2, NOW(), NOW()),
    (@q_id, 'Creating a forecast chart automatically', 0, 3, NOW(), NOW()),
    (@q_id, 'Finding the input value a formula needs to reach a target result', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'Which What-If Analysis tool lets you save and switch between sets of input values, such as best case, worst case and most likely case?', 'mcq', 1.00, 0.00, NULL, 'Scenario Manager stores named sets of inputs and can create a summary report comparing their results.', 59, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Flash Fill', 0, 1, NOW(), NOW()),
    (@q_id, 'Goal Seek', 0, 2, NOW(), NOW()),
    (@q_id, 'Data Table', 0, 3, NOW(), NOW()),
    (@q_id, 'Scenario Manager', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_3, 'How is Solver different from Goal Seek?', 'mcq', 1.00, 0.00, NULL, 'Goal Seek changes one input cell for one target. Solver is an add-in: enable it from File > Options > Add-ins and it appears on the Data tab.', 60, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Solver can change only one input cell', 0, 1, NOW(), NOW()),
    (@q_id, 'Solver is on the Home tab by default', 0, 2, NOW(), NOW()),
    (@q_id, 'Solver works only with text data', 0, 3, NOW(), NOW()),
    (@q_id, 'Solver can change several input cells under constraints to maximise, minimise or hit a target value', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Which shortcut turns AutoFilter on or off for the selected data?', 'mcq', 1.00, 0.00, NULL, 'Ctrl + Shift + L adds or removes the filter drop-down arrows on the header row.', 61, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Alt + F', 0, 1, NOW(), NOW()),
    (@q_id, 'Ctrl + Shift + L', 1, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + F', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl + Shift + F', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'You need to sort by Region, and then by Sales from largest to smallest within each region. What should you use?', 'mcq', 1.00, 0.00, NULL, 'The Sort dialog accepts multiple levels. The first level is the main sort and each added level sorts within it.', 62, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Text to Columns', 0, 1, NOW(), NOW()),
    (@q_id, 'Remove Duplicates', 0, 2, NOW(), NOW()),
    (@q_id, 'Data > Sort, then Add Level for the second sort key', 1, 3, NOW(), NOW()),
    (@q_id, 'Filter by Color', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'How do you sort month names in calendar order (Jan, Feb, Mar) instead of alphabetical order?', 'mcq', 1.00, 0.00, NULL, 'Custom Lists let you sort in a defined order such as months, weekdays or a list of your own, like zone names.', 63, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Sort by cell colour', 0, 1, NOW(), NOW()),
    (@q_id, 'Sort A to Z', 0, 2, NOW(), NOW()),
    (@q_id, 'In the Sort dialog, choose Order > Custom List and pick the month list', 1, 3, NOW(), NOW()),
    (@q_id, 'Apply Data Validation to the month column', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What can Advanced Filter do that a normal AutoFilter cannot?', 'mcq', 1.00, 0.00, NULL, 'Advanced Filter (Data > Sort & Filter > Advanced) supports complex AND/OR criteria and can also extract unique records only.', 64, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Show filter arrows on headers', 0, 1, NOW(), NOW()),
    (@q_id, 'Change the font of filtered rows', 0, 2, NOW(), NOW()),
    (@q_id, 'Filter using a separate criteria range and copy the results to another location', 1, 3, NOW(), NOW()),
    (@q_id, 'Sort data alphabetically', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'After filtering a list, which formula adds up only the visible rows of B2:B100?', 'mcq', 1.00, 0.00, NULL, 'SUBTOTAL ignores rows hidden by a filter, and function number 9 means SUM. Use 109 to also ignore rows hidden manually.', 65, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '=SUM(B2:B100)', 0, 1, NOW(), NOW()),
    (@q_id, '=SUBTOTAL(9,B2:B100)', 1, 2, NOW(), NOW()),
    (@q_id, '=SUMIF(B2:B100,"visible")', 0, 3, NOW(), NOW()),
    (@q_id, '=SUMPRODUCT(B2:B100)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What does =UNIQUE(A2:A100) return?', 'mcq', 1.00, 0.00, NULL, 'UNIQUE is a dynamic array function that spills its results. It is available in Excel 2021, Excel 2024 and Microsoft 365. Wrap it in COUNTA to count the distinct values.', 66, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A list of the distinct values in the range', 1, 1, NOW(), NOW()),
    (@q_id, 'Only the first value', 0, 2, NOW(), NOW()),
    (@q_id, 'TRUE if all values are unique', 0, 3, NOW(), NOW()),
    (@q_id, 'The count of unique values', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What does =FILTER(A2:C100, C2:C100>50000) return?', 'mcq', 1.00, 0.00, NULL, 'FILTER spills every matching row. Add a third argument such as "No records" to handle the case when nothing matches.', 67, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Only the first row where column C is greater than 50,000', 0, 1, NOW(), NOW()),
    (@q_id, 'All rows from A2:C100 where column C is greater than 50,000', 1, 2, NOW(), NOW()),
    (@q_id, 'The sum of column C values above 50,000', 0, 3, NOW(), NOW()),
    (@q_id, 'The count of values greater than 50,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What does the #SPILL! error mean?', 'mcq', 1.00, 0.00, NULL, 'Clear the cells blocking the spill range, or move the formula to a place with enough empty space.', 68, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The function name is misspelled', 0, 1, NOW(), NOW()),
    (@q_id, 'A number was divided by zero', 0, 2, NOW(), NOW()),
    (@q_id, 'A dynamic array formula cannot show its results because cells in the spill range are not empty', 1, 3, NOW(), NOW()),
    (@q_id, 'The formula refers to a deleted cell', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What does =SORT(A2:B20,2,-1) do?', 'mcq', 1.00, 0.00, NULL, 'SORT(array, sort_index, sort_order): 1 is ascending and -1 is descending. The original data stays unchanged.', 69, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Sorts only row 2 in descending order', 0, 1, NOW(), NOW()),
    (@q_id, 'Sorts the range by its 2nd column in ascending order', 0, 2, NOW(), NOW()),
    (@q_id, 'Sorts the range by its 2nd column in descending order', 1, 3, NOW(), NOW()),
    (@q_id, 'Sorts the range by its 1st column in descending order', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'In a filter or COUNTIF criteria such as "K*", what does the asterisk (*) represent?', 'mcq', 1.00, 0.00, NULL, '* matches any sequence of characters and ? matches exactly one character, so "K*" matches Kolkata, Kanpur and Kochi.', 70, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Only numeric digits', 0, 1, NOW(), NOW()),
    (@q_id, 'Any number of characters', 1, 2, NOW(), NOW()),
    (@q_id, 'The letter K repeated', 0, 3, NOW(), NOW()),
    (@q_id, 'Exactly one character', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'You place a numeric field with no blank cells in the Values area of a Pivot Table. Which summary does Excel apply by default?', 'mcq', 1.00, 0.00, NULL, 'Numeric fields default to Sum. If the column contains blanks or text, Excel defaults to Count instead.', 71, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Max', 0, 1, NOW(), NOW()),
    (@q_id, 'Count', 0, 2, NOW(), NOW()),
    (@q_id, 'Average', 0, 3, NOW(), NOW()),
    (@q_id, 'Sum', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Which Pivot Table filter is built specifically for date fields, letting you filter by years, quarters, months or days on a slider?', 'mcq', 1.00, 0.00, NULL, 'Timelines (PivotTable Analyze > Insert Timeline) work only with date fields. Slicers work with any field.', 72, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Timeline', 1, 1, NOW(), NOW()),
    (@q_id, 'Data Bar', 0, 2, NOW(), NOW()),
    (@q_id, 'Slicer', 0, 3, NOW(), NOW()),
    (@q_id, 'Sparkline', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'The source data of a Pivot Table has changed. How do you update the Pivot Table?', 'mcq', 1.00, 0.00, NULL, 'Pivot Tables do not recalculate on their own. Ctrl + Alt + F5 refreshes every Pivot Table and connection in the workbook.', 73, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Press F4', 0, 1, NOW(), NOW()),
    (@q_id, 'Press Ctrl + Z', 0, 2, NOW(), NOW()),
    (@q_id, 'Refresh it (PivotTable Analyze > Refresh, or Alt + F5)', 1, 3, NOW(), NOW()),
    (@q_id, 'Nothing, Pivot Tables update on every edit', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What is a Calculated Field in a Pivot Table?', 'mcq', 1.00, 0.00, NULL, 'Insert it from PivotTable Analyze > Fields, Items & Sets > Calculated Field.', 74, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A field copied from another workbook', 0, 1, NOW(), NOW()),
    (@q_id, 'A field that is hidden from the field list', 0, 2, NOW(), NOW()),
    (@q_id, 'The Grand Total row', 0, 3, NOW(), NOW()),
    (@q_id, 'A new field created with a formula that uses other fields, such as Profit = Sales - Cost', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'How do you summarise daily dates in a Pivot Table by month, quarter or year?', 'mcq', 1.00, 0.00, NULL, 'Group lets you pick Months, Quarters and Years together. Newer versions also group dates automatically when the field is added.', 75, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Use Text to Columns on the date field', 0, 1, NOW(), NOW()),
    (@q_id, 'Sort the dates from oldest to newest', 0, 2, NOW(), NOW()),
    (@q_id, 'Apply a custom number format to the dates', 0, 3, NOW(), NOW()),
    (@q_id, 'Right-click a date in the Pivot Table and choose Group', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What does Show Values As > % of Grand Total display?', 'mcq', 1.00, 0.00, NULL, 'Show Values As also offers % of Row Total, % of Column Total, Difference From, Running Total In and Rank options.', 76, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The rank of each value', 0, 1, NOW(), NOW()),
    (@q_id, 'Each value as a percentage of the overall total', 1, 2, NOW(), NOW()),
    (@q_id, 'The difference from the previous item', 0, 3, NOW(), NOW()),
    (@q_id, 'Each value as a percentage of its row total only', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What is a Pivot Chart?', 'mcq', 1.00, 0.00, NULL, 'A Pivot Chart shares the field layout of its Pivot Table, so filtering one updates the other.', 77, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A chart that cannot be filtered', 0, 1, NOW(), NOW()),
    (@q_id, 'A static picture of a Pivot Table', 0, 2, NOW(), NOW()),
    (@q_id, 'A chart linked to a Pivot Table that changes when the Pivot Table\'s filters or layout change', 1, 3, NOW(), NOW()),
    (@q_id, 'A chart that works only in Google Sheets', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'Which function pulls a specific value out of a Pivot Table using field and item names?', 'mcq', 1.00, 0.00, NULL, 'Excel inserts GETPIVOTDATA automatically when you click a Pivot Table cell while writing a formula. It keeps returning the right value when the layout changes, as long as the item is still visible.', 78, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'DGET', 0, 1, NOW(), NOW()),
    (@q_id, 'GETPIVOTDATA', 1, 2, NOW(), NOW()),
    (@q_id, 'PIVOTVALUE', 0, 3, NOW(), NOW()),
    (@q_id, 'VLOOKUP', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'How do you make one Slicer control two Pivot Tables built on the same data source?', 'mcq', 1.00, 0.00, NULL, 'Right-click the Slicer, choose Report Connections and tick every Pivot Table it should filter.', 79, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Use Name Manager', 0, 1, NOW(), NOW()),
    (@q_id, 'Use Report Connections on the Slicer', 1, 2, NOW(), NOW()),
    (@q_id, 'Use Freeze Panes', 0, 3, NOW(), NOW()),
    (@q_id, 'Use Data Validation', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_4, 'What are the four areas of the PivotTable Fields pane?', 'mcq', 1.00, 0.00, NULL, 'Rows and Columns set the layout, Values holds the numbers to summarise and Filters limits the data for the whole report.', 80, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Fields, Items, Sets and Groups', 0, 1, NOW(), NOW()),
    (@q_id, 'Filters, Columns, Rows and Values', 1, 2, NOW(), NOW()),
    (@q_id, 'Source, Target, Range and Result', 0, 3, NOW(), NOW()),
    (@q_id, 'Header, Body, Footer and Total', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'By default, which cells become non-editable when you protect a worksheet?', 'mcq', 1.00, 0.00, NULL, 'Every cell has the Locked property ticked by default. It only takes effect once the sheet is protected.', 81, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Only cells that contain formulas', 0, 1, NOW(), NOW()),
    (@q_id, 'Only the header row', 0, 2, NOW(), NOW()),
    (@q_id, 'Only blank cells', 0, 3, NOW(), NOW()),
    (@q_id, 'All cells, because every cell is Locked by default', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'On a protected sheet, you want users to type only in the input cells. What should you do before protecting the sheet?', 'mcq', 1.00, 0.00, NULL, 'Unlocked cells stay editable after protection, while all locked cells are blocked.', 82, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Hide the input cells', 0, 1, NOW(), NOW()),
    (@q_id, 'Apply bold formatting to the input cells', 0, 2, NOW(), NOW()),
    (@q_id, 'Select the input cells, open Format Cells > Protection and untick Locked', 1, 3, NOW(), NOW()),
    (@q_id, 'Add a comment to the input cells', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'How do you stop formulas from showing in the formula bar?', 'mcq', 1.00, 0.00, NULL, 'The Hidden property, like Locked, works only after Review > Protect Sheet is applied. Ctrl + ` toggles Show Formulas, which displays formulas rather than hiding them.', 83, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Hide the column', 0, 1, NOW(), NOW()),
    (@q_id, 'Change the font colour to white', 0, 2, NOW(), NOW()),
    (@q_id, 'Press Ctrl + ` (grave accent)', 0, 3, NOW(), NOW()),
    (@q_id, 'Tick Hidden in Format Cells > Protection, then protect the sheet', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'What does Protect Workbook (structure) prevent?', 'mcq', 1.00, 0.00, NULL, 'Structure protection guards the sheet tabs, while Protect Sheet guards cell contents. They are separate features.', 84, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Adding, deleting, renaming, moving or hiding worksheets', 1, 1, NOW(), NOW()),
    (@q_id, 'Printing the workbook', 0, 2, NOW(), NOW()),
    (@q_id, 'Editing values in cells', 0, 3, NOW(), NOW()),
    (@q_id, 'Opening the file without a password', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Where do you set a password that is required just to open an Excel file?', 'mcq', 1.00, 0.00, NULL, 'Encryption blocks opening the file. Microsoft cannot recover a lost password, so store it safely.', 85, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Data > Data Validation', 0, 1, NOW(), NOW()),
    (@q_id, 'View > Freeze Panes', 0, 2, NOW(), NOW()),
    (@q_id, 'Review > Protect Sheet', 0, 3, NOW(), NOW()),
    (@q_id, 'File > Info > Protect Workbook > Encrypt with Password', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Which feature lets chosen ranges on a protected sheet stay editable, optionally with their own password?', 'mcq', 1.00, 0.00, NULL, 'Allow Edit Ranges is in the Protect group of the Review tab. Set up the ranges first, then protect the sheet.', 86, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Track Changes', 0, 1, NOW(), NOW()),
    (@q_id, 'Mark as Final', 0, 2, NOW(), NOW()),
    (@q_id, 'Allow Edit Ranges', 1, 3, NOW(), NOW()),
    (@q_id, 'Share Workbook', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'In a Mail Merge, what role does the Excel workbook play?', 'mcq', 1.00, 0.00, NULL, 'Each row becomes one letter, email or certificate, and each column header becomes a merge field.', 87, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The email server', 0, 1, NOW(), NOW()),
    (@q_id, 'The data source that holds the recipient list', 1, 2, NOW(), NOW()),
    (@q_id, 'The main document with the letter text', 0, 3, NOW(), NOW()),
    (@q_id, 'The final merged output', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'From which application and tab is a Mail Merge usually started?', 'mcq', 1.00, 0.00, NULL, 'Word\'s Mailings tab has Start Mail Merge, Select Recipients (Use an Existing List for an Excel file) and Insert Merge Field.', 88, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Microsoft Excel, Review tab', 0, 1, NOW(), NOW()),
    (@q_id, 'Microsoft Excel, Data tab', 0, 2, NOW(), NOW()),
    (@q_id, 'Microsoft PowerPoint, Insert tab', 0, 3, NOW(), NOW()),
    (@q_id, 'Microsoft Word, Mailings tab', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'You insert a merge field for the Excel column Name into a Word document. How does it appear?', 'mcq', 1.00, 0.00, NULL, 'Merge fields appear inside chevrons. Use Preview Results to see real names from the Excel sheet.', 89, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '#Name#', 0, 1, NOW(), NOW()),
    (@q_id, '$Name$', 0, 2, NOW(), NOW()),
    (@q_id, '[Name]', 0, 3, NOW(), NOW()),
    (@q_id, '«Name»', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'You share a Google Sheet so a colleague can add comments but not change any data. Which access role do you choose?', 'mcq', 1.00, 0.00, NULL, 'Viewers can only see the file, Commenters can see and comment, and Editors can change the content.', 90, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Editor', 0, 1, NOW(), NOW()),
    (@q_id, 'Viewer', 0, 2, NOW(), NOW()),
    (@q_id, 'Commenter', 1, 3, NOW(), NOW()),
    (@q_id, 'Owner', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Which Google Sheets function brings in a range of data from another Google Sheets file?', 'mcq', 1.00, 0.00, NULL, '=IMPORTRANGE("spreadsheet_url","Sheet1!A1:D50"). The first time, you click Allow access to connect the two files.', 91, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'IMPORTRANGE', 1, 1, NOW(), NOW()),
    (@q_id, 'IMPORTHTML', 0, 2, NOW(), NOW()),
    (@q_id, 'IMPORTXML', 0, 3, NOW(), NOW()),
    (@q_id, 'IMPORTDATA', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'What happens when you upload an .xlsx file to Google Drive?', 'mcq', 1.00, 0.00, NULL, 'Most formulas carry over, but Excel-only features such as VBA macros and Power Pivot data models do not work in Google Sheets.', 92, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'It can be opened and edited in Google Sheets, or converted into a Google Sheets file', 1, 1, NOW(), NOW()),
    (@q_id, 'It is deleted after 24 hours', 0, 2, NOW(), NOW()),
    (@q_id, 'All its formulas turn into plain values', 0, 3, NOW(), NOW()),
    (@q_id, 'It can only be downloaded, never opened', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'In which file format must a workbook containing VBA macros be saved?', 'mcq', 1.00, 0.00, NULL, 'The .xlsx format cannot store macros, so Excel asks you to choose a macro-enabled format such as .xlsm.', 93, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '.xlsm', 1, 1, NOW(), NOW()),
    (@q_id, '.xlsx', 0, 2, NOW(), NOW()),
    (@q_id, '.xltx', 0, 3, NOW(), NOW()),
    (@q_id, '.csv', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Which shortcut opens the Visual Basic for Applications (VBA) editor?', 'mcq', 1.00, 0.00, NULL, 'Alt + F8 opens the Macro dialog to run macros, and F11 creates a chart on a new sheet.', 94, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F11', 0, 1, NOW(), NOW()),
    (@q_id, 'Alt + F8', 0, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + F11', 0, 3, NOW(), NOW()),
    (@q_id, 'Alt + F11', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'What is Power Query mainly used for?', 'mcq', 1.00, 0.00, NULL, 'Power Query is under Data > Get & Transform Data in Excel 2016 and later. Every cleaning step is recorded and re-runs on Refresh.', 95, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Protecting a workbook with a password', 0, 1, NOW(), NOW()),
    (@q_id, 'Importing, cleaning and transforming data with steps that can be refreshed', 1, 2, NOW(), NOW()),
    (@q_id, 'Recording keyboard macros', 0, 3, NOW(), NOW()),
    (@q_id, 'Creating Word mail merge letters', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'What is Power Pivot used for?', 'mcq', 1.00, 0.00, NULL, 'Power Pivot handles large datasets and lets one Pivot Table report on several related tables.', 96, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Building a Data Model that links multiple tables through relationships and calculates measures with DAX', 1, 1, NOW(), NOW()),
    (@q_id, 'Formatting Pivot Tables with colours', 0, 2, NOW(), NOW()),
    (@q_id, 'Converting a Pivot Table into a chart', 0, 3, NOW(), NOW()),
    (@q_id, 'Protecting Pivot Tables from changes', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'What does the #N/A error most commonly mean?', 'mcq', 1.00, 0.00, NULL, 'Check for extra spaces, numbers stored as text or a missing value. A column that is too narrow shows ##### instead.', 97, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A number was divided by zero', 0, 1, NOW(), NOW()),
    (@q_id, 'A lookup function could not find the value it was searching for', 1, 2, NOW(), NOW()),
    (@q_id, 'A referenced cell was deleted', 0, 3, NOW(), NOW()),
    (@q_id, 'The column is too narrow', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'When does the #REF! error appear?', 'mcq', 1.00, 0.00, NULL, 'Deleting a row or column that a formula depends on is the most common cause.', 98, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'When text is used in a maths operation', 0, 1, NOW(), NOW()),
    (@q_id, 'When a formula refers to a cell or range that is no longer valid, such as a deleted column', 1, 2, NOW(), NOW()),
    (@q_id, 'When a function name is misspelled', 0, 3, NOW(), NOW()),
    (@q_id, 'When a lookup value is not found', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Why would Excel show the #NAME? error?', 'mcq', 1.00, 0.00, NULL, 'Example: =SUMM(A1:A5). Text typed inside a formula without quotes also causes #NAME?.', 99, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The result is too large to display', 0, 1, NOW(), NOW()),
    (@q_id, 'Two ranges do not intersect', 0, 2, NOW(), NOW()),
    (@q_id, 'It does not recognise text in the formula, such as a misspelled function or an undefined name', 1, 3, NOW(), NOW()),
    (@q_id, 'A number was divided by zero', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, @set_id_5, 'Which shortcut enters today\'s date as a fixed value in the active cell?', 'mcq', 1.00, 0.00, NULL, 'Ctrl + ; enters the current date and Ctrl + Shift + ; enters the current time. Unlike =TODAY(), these values do not change later.', 100, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Ctrl + D', 0, 1, NOW(), NOW()),
    (@q_id, 'Ctrl + ;', 1, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + Shift + ;', 0, 3, NOW(), NOW()),
    (@q_id, 'Ctrl + T', 0, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- TEST: SAP S/4HANA FICO Employability Test (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_tests` (`title`, `slug`, `description`, `instructions`, `total_marks`, `total_time_limit`, `pass_marks`, `negative_marks_per_question`, `randomize_questions`, `prevent_copy_paste`, `prevent_right_click`, `prevent_dev_tools`, `status`, `created_at`, `updated_at`) VALUES ('SAP S/4HANA FICO Employability Test', 'sap-fico-employability-test', '20 scenario-based SAP S/4HANA Financial Accounting & Controlling (FICO) questions testing Universal Journal (ACDOCA), MIGO/MIRO, O2C, FBL5N/FB08, Business Partner (BP), F110, Cost Centres, F.81, FAGL_FCV, AFAB and Fiscal Year Variants.', '<p>1. This assessment evaluates practical <strong>SAP S/4HANA FICO</strong> readiness across <strong>20 real-work questions</strong> (1 mark each).</p><p>2. Time limit is <strong>20 minutes</strong> with zero negative marking.</p><p>3. Read each transaction scenario carefully and select the best answer before clicking Submit Test.</p>', 20.00, 20, 10.00, 0.00, 0, 1, 1, 1, 'active', NOW(), NOW());
SET @test_id = LAST_INSERT_ID();

INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'In SAP S/4HANA, which table is the Universal Journal that stores Financial Accounting and Controlling line items together?', 'mcq', 1.00, 0.00, NULL, 'ACDOCA is the Universal Journal. It holds G/L, Controlling, Asset Accounting and other line items in one table, so FI and CO no longer need separate reconciliation.', 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'BSEG', 0, 1, NOW(), NOW()),
    (@q_id, 'ACDOCA', 1, 2, NOW(), NOW()),
    (@q_id, 'COEP', 0, 3, NOW(), NOW()),
    (@q_id, 'FAGLFLEXT', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'You are working in one SAP GUI screen and want to open FB50 in a new session, keeping the current screen open. What do you type in the command field?', 'mcq', 1.00, 0.00, NULL, '/o opens the transaction in a new session. /n opens it in the same session and closes the current transaction.', 2, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '/nFB50', 0, 1, NOW(), NOW()),
    (@q_id, '/*FB50', 0, 2, NOW(), NOW()),
    (@q_id, '/iFB50', 0, 3, NOW(), NOW()),
    (@q_id, '/oFB50', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Goods are received in MIGO against a purchase order for a stock material. Which accounting entry does SAP post?', 'mcq', 1.00, 0.00, NULL, 'The goods receipt increases stock and credits the GR/IR clearing account. The vendor is credited later, when the invoice is posted in MIRO.', 3, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Debit Inventory, Credit GR/IR Clearing', 1, 1, NOW(), NOW()),
    (@q_id, 'Debit GR/IR Clearing, Credit Vendor', 0, 2, NOW(), NOW()),
    (@q_id, 'Debit Vendor, Credit Bank', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Cost of Goods Sold, Credit Inventory', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'In a standard sale from stock, at which step does SAP post the Cost of Goods Sold entry?', 'mcq', 1.00, 0.00, NULL, 'Goods issue reduces inventory and posts Cost of Goods Sold. The billing document posts the customer receivable and the revenue.', 4, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Creating the sales order', 0, 1, NOW(), NOW()),
    (@q_id, 'Creating the outbound delivery', 0, 2, NOW(), NOW()),
    (@q_id, 'Posting the goods issue', 1, 3, NOW(), NOW()),
    (@q_id, 'Creating the billing document', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A customer says an invoice has already been paid. Which transaction do you open to check that customer\'s open and cleared line items?', 'mcq', 1.00, 0.00, NULL, 'FBL5N displays customer line items. FBL1N is for vendor line items, FAGLL03 is for G/L line items, and F-28 posts an incoming payment.', 5, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'FBL1N', 0, 1, NOW(), NOW()),
    (@q_id, 'FBL5N', 1, 2, NOW(), NOW()),
    (@q_id, 'FAGLL03', 0, 3, NOW(), NOW()),
    (@q_id, 'F-28', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A journal entry was posted to the wrong G/L account. Which transaction do you use to reverse the posted document?', 'mcq', 1.00, 0.00, NULL, 'FB08 reverses a posted document. FB02 changes limited fields only, FB03 displays a document, and FBV0 posts a parked document.', 6, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'FB02', 0, 1, NOW(), NOW()),
    (@q_id, 'FB03', 0, 2, NOW(), NOW()),
    (@q_id, 'FBV0', 0, 3, NOW(), NOW()),
    (@q_id, 'FB08', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which statement about a parked document in SAP is correct?', 'mcq', 1.00, 0.00, NULL, 'A parked document is saved for completion or review. It can still be edited, and account balances change only after it is posted.', 7, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'It does not update G/L balances until it is posted', 1, 1, NOW(), NOW()),
    (@q_id, 'It updates G/L balances at once and cannot be edited', 0, 2, NOW(), NOW()),
    (@q_id, 'It reverses automatically on the first day of the next period', 0, 3, NOW(), NOW()),
    (@q_id, 'It clears the open items of the vendor when it is saved', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'In SAP S/4HANA, which transaction is used to create and maintain vendor and customer master data?', 'mcq', 1.00, 0.00, NULL, 'S/4HANA uses the Business Partner (BP) as the single entry point for vendor and customer master data. The older vendor and customer transactions redirect to BP.', 8, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'XK01', 0, 1, NOW(), NOW()),
    (@q_id, 'FD01', 0, 2, NOW(), NOW()),
    (@q_id, 'BP', 1, 3, NOW(), NOW()),
    (@q_id, 'FS00', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which transaction runs the automatic payment program for vendor invoices that are due?', 'mcq', 1.00, 0.00, NULL, 'F110 selects due items, creates the payment proposal and posts the payment run. F-53 is for posting a manual outgoing payment.', 9, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F110', 1, 1, NOW(), NOW()),
    (@q_id, 'F-53', 0, 2, NOW(), NOW()),
    (@q_id, 'FB60', 0, 3, NOW(), NOW()),
    (@q_id, 'FBL1N', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'An electricity expense was posted to the wrong cost centre. Which transaction lets you repost the primary cost to the correct cost centre within Controlling?', 'mcq', 1.00, 0.00, NULL, 'KB11N is used for manual reposting of primary costs. KS01 creates a cost centre, KSB1 shows its actual line items, and KSU5 runs an assessment cycle.', 10, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'KS01', 0, 1, NOW(), NOW()),
    (@q_id, 'KSB1', 0, 2, NOW(), NOW()),
    (@q_id, 'KSU5', 0, 3, NOW(), NOW()),
    (@q_id, 'KB11N', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A month-end accrual was entered in FBS1 with a reversal date in the next period. Which transaction runs the reversal of such documents?', 'mcq', 1.00, 0.00, NULL, 'F.81 reverses accrual and deferral documents using the reversal date entered in FBS1. F.13 is used for automatic clearing of open items.', 11, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F.13', 0, 1, NOW(), NOW()),
    (@q_id, 'F.81', 1, 2, NOW(), NOW()),
    (@q_id, 'F.01', 0, 3, NOW(), NOW()),
    (@q_id, 'FBS1', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What is the main use of the group chart of accounts?', 'mcq', 1.00, 0.00, NULL, 'The operating chart is used for daily postings, the country chart for local legal reporting, and the group chart for consolidated reporting.', 12, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Daily journal postings in each company code', 0, 1, NOW(), NOW()),
    (@q_id, 'Statutory reporting for one country', 0, 2, NOW(), NOW()),
    (@q_id, 'Consolidated reporting across company codes', 1, 3, NOW(), NOW()),
    (@q_id, 'Maintaining vendor reconciliation accounts', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'At month end, open foreign currency items must be revalued at the closing exchange rate. Which transaction is used in S/4HANA?', 'mcq', 1.00, 0.00, NULL, 'FAGL_FCV runs foreign currency valuation and posts unrealised exchange gains or losses. OB08 is where the exchange rates are maintained.', 13, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'OB08', 0, 1, NOW(), NOW()),
    (@q_id, 'OB52', 0, 2, NOW(), NOW()),
    (@q_id, 'FAGLGVTR', 0, 3, NOW(), NOW()),
    (@q_id, 'FAGL_FCV', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Why is the Trading Partner field filled in an intercompany posting?', 'mcq', 1.00, 0.00, NULL, 'The trading partner records which group company is on the other side of the transaction. Consolidation uses it to find and eliminate intercompany balances.', 14, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'To identify the bank that settles payments between group companies', 0, 1, NOW(), NOW()),
    (@q_id, 'To identify the group company involved, so balances can be eliminated', 1, 2, NOW(), NOW()),
    (@q_id, 'To identify the tax code used on invoices between group companies', 0, 3, NOW(), NOW()),
    (@q_id, 'To identify the employee who approved the intercompany invoice', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which transaction generates the Balance Sheet and Profit & Loss report using a financial statement version?', 'mcq', 1.00, 0.00, NULL, 'F.01 runs the financial statements. OB58 is where the financial statement version, meaning the report structure, is defined.', 15, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F.01', 1, 1, NOW(), NOW()),
    (@q_id, 'OB58', 0, 2, NOW(), NOW()),
    (@q_id, 'OB52', 0, 3, NOW(), NOW()),
    (@q_id, 'FS00', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A user cannot post an invoice because SAP says the posting period is not open. Which transaction is used to open the period?', 'mcq', 1.00, 0.00, NULL, 'OB52 controls which posting periods are open for each posting period variant and account type. Access is normally limited to authorised finance users.', 16, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'OB58', 0, 1, NOW(), NOW()),
    (@q_id, 'OB08', 0, 2, NOW(), NOW()),
    (@q_id, 'OB52', 1, 3, NOW(), NOW()),
    (@q_id, 'F110', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which transaction executes the periodic depreciation run in SAP S/4HANA?', 'mcq', 1.00, 0.00, NULL, 'AFAB posts periodic depreciation. AS01 creates an asset master record, ABAVN posts asset retirement by scrapping, and AW01N opens the Asset Explorer.', 17, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'AS01', 0, 1, NOW(), NOW()),
    (@q_id, 'AFAB', 1, 2, NOW(), NOW()),
    (@q_id, 'ABAVN', 0, 3, NOW(), NOW()),
    (@q_id, 'AW01N', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A material uses moving average price. Stock is 100 units at Rs 10 each. Another 100 units are received at Rs 14 each. What is the new moving average price?', 'mcq', 1.00, 0.00, NULL, 'Total value is Rs 1,000 + Rs 1,400 = Rs 2,400. Total quantity is 200 units. Rs 2,400 / 200 = Rs 12 per unit.', 18, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Rs 10', 0, 1, NOW(), NOW()),
    (@q_id, 'Rs 11', 0, 2, NOW(), NOW()),
    (@q_id, 'Rs 12', 1, 3, NOW(), NOW()),
    (@q_id, 'Rs 14', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'An Indian company follows an April to March financial year. Which standard SAP fiscal year variant matches this?', 'mcq', 1.00, 0.00, NULL, 'V3 covers April to March with 4 special periods. K4 follows the calendar year, V6 runs July to June, and V9 runs October to September.', 19, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'V3', 1, 1, NOW(), NOW()),
    (@q_id, 'K4', 0, 2, NOW(), NOW()),
    (@q_id, 'V6', 0, 3, NOW(), NOW()),
    (@q_id, 'V9', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'How is a primary cost element created in SAP S/4HANA?', 'mcq', 1.00, 0.00, NULL, 'In S/4HANA, cost elements are G/L accounts. A primary cost element is created in FS00 with the account type Primary Costs or Revenue.', 20, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'In KA01, as a separate cost element master', 0, 1, NOW(), NOW()),
    (@q_id, 'In KS01, as part of the cost centre master', 0, 2, NOW(), NOW()),
    (@q_id, 'In KO01, as part of an internal order', 0, 3, NOW(), NOW()),
    (@q_id, 'In FS00, as a G/L account', 1, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- TEST: TallyPrime & GST Employability Test (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_tests` (`title`, `slug`, `description`, `instructions`, `total_marks`, `total_time_limit`, `pass_marks`, `negative_marks_per_question`, `randomize_questions`, `prevent_copy_paste`, `prevent_right_click`, `prevent_dev_tools`, `status`, `created_at`, `updated_at`) VALUES ('TallyPrime & GST Employability Test', 'tallyprime-employability-test', '20 hands-on TallyPrime, GST, TDS, EPF/ESI Payroll, Inventory & Bank Reconciliation employability questions designed to verify practical accounting readiness.', '<p>1. This assessment covers <strong>20 practical TallyPrime, GST, TDS and Payroll questions</strong> (1 mark each).</p><p>2. Time limit is <strong>20 minutes</strong> with no negative marking.</p><p>3. Choose the most accurate option for each accounting workflow scenario.</p>', 20.00, 20, 10.00, 0.00, 0, 1, 1, 1, 'active', NOW(), NOW());
SET @test_id = LAST_INSERT_ID();

INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'How many predefined accounting groups does TallyPrime provide by default?', 'mcq', 1.00, 0.00, NULL, 'TallyPrime has 28 predefined groups: 15 primary groups and 13 sub-groups. You can also create your own groups.', 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '15', 0, 1, NOW(), NOW()),
    (@q_id, '28', 1, 2, NOW(), NOW()),
    (@q_id, '34', 0, 3, NOW(), NOW()),
    (@q_id, '13', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which shortcut opens the Company menu in TallyPrime, where you can create, alter or select a company?', 'mcq', 1.00, 0.00, NULL, 'Alt + K opens the Company menu. Alt + G is Go To, Ctrl + G is Switch To and Alt + Y opens the Data menu.', 2, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Alt + G', 0, 1, NOW(), NOW()),
    (@q_id, 'Alt + Y', 0, 2, NOW(), NOW()),
    (@q_id, 'Ctrl + G', 0, 3, NOW(), NOW()),
    (@q_id, 'Alt + K', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A business wants to track travel expenses branch by branch without creating a separate travel ledger for each branch. Which TallyPrime feature should it use?', 'mcq', 1.00, 0.00, NULL, 'Cost Centres let you allocate the same expense ledger across branches, departments or projects and view a report for each one.', 3, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Cost Centres', 1, 1, NOW(), NOW()),
    (@q_id, 'Stock Groups', 0, 2, NOW(), NOW()),
    (@q_id, 'Godowns', 0, 3, NOW(), NOW()),
    (@q_id, 'Units of Measure', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Cash from the office is deposited into the company\'s bank account. Which voucher should be used to record this in TallyPrime?', 'mcq', 1.00, 0.00, NULL, 'A Contra voucher records fund transfers between cash and bank accounts, or between two bank accounts.', 4, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Payment (F5)', 0, 1, NOW(), NOW()),
    (@q_id, 'Receipt (F6)', 0, 2, NOW(), NOW()),
    (@q_id, 'Contra (F4)', 1, 3, NOW(), NOW()),
    (@q_id, 'Journal (F7)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which voucher type is used to record year-end depreciation on a fixed asset?', 'mcq', 1.00, 0.00, NULL, 'Depreciation is a non-cash adjustment, so it is recorded in a Journal voucher (F7) by debiting Depreciation and crediting the asset.', 5, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Payment', 0, 1, NOW(), NOW()),
    (@q_id, 'Journal', 1, 2, NOW(), NOW()),
    (@q_id, 'Contra', 0, 3, NOW(), NOW()),
    (@q_id, 'Purchase', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'When you manually reconcile a bank ledger in TallyPrime, what do you enter against each transaction that appears in the bank statement?', 'mcq', 1.00, 0.00, NULL, 'The bank date is the date on which the transaction was cleared by the bank. Entries without a bank date remain unreconciled.', 6, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Voucher number', 0, 1, NOW(), NOW()),
    (@q_id, 'Ledger opening balance', 0, 2, NOW(), NOW()),
    (@q_id, 'Party\'s GSTIN', 0, 3, NOW(), NOW()),
    (@q_id, 'Bank date', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which voucher is used to transfer stock from one godown to another in TallyPrime?', 'mcq', 1.00, 0.00, NULL, 'A Stock Journal (Alt + F7) moves items from a source godown to a destination godown without recording a purchase or sale.', 7, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Stock Journal', 1, 1, NOW(), NOW()),
    (@q_id, 'Physical Stock', 0, 2, NOW(), NOW()),
    (@q_id, 'Receipt Note', 0, 3, NOW(), NOW()),
    (@q_id, 'Debit Note', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What does a Bill of Materials (BoM) define for a stock item in TallyPrime?', 'mcq', 1.00, 0.00, NULL, 'A BoM lists the components and their quantities needed to manufacture the item. It is used while recording a Manufacturing Journal.', 8, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'The list of customers who buy it', 0, 1, NOW(), NOW()),
    (@q_id, 'The GST returns filed for it', 0, 2, NOW(), NOW()),
    (@q_id, 'The components and quantities needed to make it', 1, 3, NOW(), NOW()),
    (@q_id, 'The bank accounts used to pay for it', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Goods are dispatched to a customer today, but the sales invoice will be raised later. Which voucher should be recorded at the time of dispatch?', 'mcq', 1.00, 0.00, NULL, 'A Delivery Note (Alt + F8) records goods sent out to a customer. A Receipt Note records goods received from a supplier.', 9, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Receipt Note', 0, 1, NOW(), NOW()),
    (@q_id, 'Delivery Note', 1, 2, NOW(), NOW()),
    (@q_id, 'Purchase Order', 0, 3, NOW(), NOW()),
    (@q_id, 'Credit Note', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A registered dealer in Maharashtra sells taxable goods to a buyer in Pune, Maharashtra. Which taxes apply to this sale?', 'mcq', 1.00, 0.00, NULL, 'A sale within the same state is an intra-state supply, so CGST and SGST are charged. IGST applies to inter-state supplies.', 10, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'IGST only', 0, 1, NOW(), NOW()),
    (@q_id, 'CGST and IGST', 0, 2, NOW(), NOW()),
    (@q_id, 'SGST and IGST', 0, 3, NOW(), NOW()),
    (@q_id, 'CGST and SGST', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A business has output IGST of ₹18,000 and eligible IGST input tax credit of ₹12,000. How much IGST is payable after using the credit?', 'mcq', 1.00, 0.00, NULL, 'Tax payable = output tax minus eligible input tax credit. ₹18,000 - ₹12,000 = ₹6,000.', 11, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '₹6,000', 1, 1, NOW(), NOW()),
    (@q_id, '₹12,000', 0, 2, NOW(), NOW()),
    (@q_id, '₹18,000', 0, 3, NOW(), NOW()),
    (@q_id, '₹30,000', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which function key opens the Company Features screen in TallyPrime, where GST can be enabled?', 'mcq', 1.00, 0.00, NULL, 'F11 opens Company Features, where GST, TDS and payroll can be enabled. F12 opens the configuration options.', 12, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'F2', 0, 1, NOW(), NOW()),
    (@q_id, 'F5', 0, 2, NOW(), NOW()),
    (@q_id, 'F11', 1, 3, NOW(), NOW()),
    (@q_id, 'F12', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which GST return contains the details of a taxpayer\'s outward supplies (sales)?', 'mcq', 1.00, 0.00, NULL, 'GSTR-1 reports details of outward supplies. GSTR-3B is a summary return, GSTR-2B is an auto-drafted ITC statement and GSTR-7 is for TDS under GST.', 13, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'GSTR-1', 1, 1, NOW(), NOW()),
    (@q_id, 'GSTR-2B', 0, 2, NOW(), NOW()),
    (@q_id, 'GSTR-3B', 0, 3, NOW(), NOW()),
    (@q_id, 'GSTR-7', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Under which group is the \'TDS Payable\' ledger normally created in TallyPrime?', 'mcq', 1.00, 0.00, NULL, 'TDS deducted from a payment is a tax liability until it is deposited with the government, so the ledger comes under Duties & Taxes.', 14, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Sundry Debtors', 0, 1, NOW(), NOW()),
    (@q_id, 'Indirect Expenses', 0, 2, NOW(), NOW()),
    (@q_id, 'Loans & Advances (Asset)', 0, 3, NOW(), NOW()),
    (@q_id, 'Duties & Taxes', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What is the standard employee contribution rate to the Employees\' Provident Fund (EPF)?', 'mcq', 1.00, 0.00, NULL, 'The standard employee contribution is 12% of PF wages. 3.67% and 8.33% are the EPF and pension portions of the employer\'s share.', 15, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '0.75%', 0, 1, NOW(), NOW()),
    (@q_id, '3.67%', 0, 2, NOW(), NOW()),
    (@q_id, '12%', 1, 3, NOW(), NOW()),
    (@q_id, '8.33%', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which top menu in TallyPrime gives you the options to back up and restore company data?', 'mcq', 1.00, 0.00, NULL, 'The backup and restore options are in the Data menu (Alt + Y). Regular backups help you recover data after a system failure.', 16, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Exchange (Alt + Z)', 0, 1, NOW(), NOW()),
    (@q_id, 'Data (Alt + Y)', 1, 2, NOW(), NOW()),
    (@q_id, 'Print (Alt + P)', 0, 3, NOW(), NOW()),
    (@q_id, 'Export (Alt + E)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'An employee covered under ESI earns ESI wages of ₹18,000 a month. If the employee contribution rate is 0.75%, how much is deducted from the salary for ESI?', 'mcq', 1.00, 0.00, NULL, '₹18,000 x 0.75% = ₹135. The employer\'s separate contribution at 3.25% is ₹585, which makes a total of ₹720.', 17, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, '₹135', 1, 1, NOW(), NOW()),
    (@q_id, '₹180', 0, 2, NOW(), NOW()),
    (@q_id, '₹585', 0, 3, NOW(), NOW()),
    (@q_id, '₹720', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'In TallyPrime payroll, which master is used to define salary components such as Basic, HRA and PF deduction?', 'mcq', 1.00, 0.00, NULL, 'Pay Heads define each earning, deduction and employer contribution. They are then used in the employee\'s salary details.', 18, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Employee Groups', 0, 1, NOW(), NOW()),
    (@q_id, 'Payroll Units', 0, 2, NOW(), NOW()),
    (@q_id, 'Attendance Types', 0, 3, NOW(), NOW()),
    (@q_id, 'Pay Heads', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which TallyPrime feature encrypts company data so that it can be opened only with a password?', 'mcq', 1.00, 0.00, NULL, 'TallyVault encrypts the company data, including the company name. If the TallyVault password is lost, access to the data is lost permanently.', 19, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Edit Log', 0, 1, NOW(), NOW()),
    (@q_id, 'TallyVault', 1, 2, NOW(), NOW()),
    (@q_id, 'Day Book', 0, 3, NOW(), NOW()),
    (@q_id, 'Voucher Class', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which report shows the closing balances of all ledgers and groups, so you can check that total debits equal total credits?', 'mcq', 1.00, 0.00, NULL, 'The Trial Balance lists debit and credit closing balances. The Day Book lists the vouchers recorded for a day or period.', 20, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Stock Summary', 0, 1, NOW(), NOW()),
    (@q_id, 'Cash Flow', 0, 2, NOW(), NOW()),
    (@q_id, 'Trial Balance', 1, 3, NOW(), NOW()),
    (@q_id, 'Day Book', 0, 4, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- TEST: Zoho Books Employability Test (20 Questions)
-- ----------------------------------------------------------------------------
INSERT INTO `employability_tests` (`title`, `slug`, `description`, `instructions`, `total_marks`, `total_time_limit`, `pass_marks`, `negative_marks_per_question`, `randomize_questions`, `prevent_copy_paste`, `prevent_right_click`, `prevent_dev_tools`, `status`, `created_at`, `updated_at`) VALUES ('Zoho Books Employability Test', 'zoho-books-employability-test', '20 practical cloud accounting questions in Zoho Books covering Chart of Accounts, Invoices, Bills, Expenses, Payments Received, Credit Notes, GST returns, E-Way Bills, Transaction Locking and Bank Reconciliation.', '<p>1. This assessment covers <strong>20 practical Zoho Books &amp; GST workflow questions</strong> (1 mark each).</p><p>2. Time limit is <strong>20 minutes</strong> with no negative marking.</p><p>3. Select the right module or accounting treatment for each business situation.</p>', 20.00, 20, 10.00, 0.00, 0, 1, 1, 1, 'active', NOW(), NOW());
SET @test_id = LAST_INSERT_ID();

INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What is Zoho Books mainly used for?', 'mcq', 1.00, 0.00, NULL, 'Zoho Books is accounting software. It handles invoices, bills, expenses, banking, GST and financial reports.', 1, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Designing websites and landing pages', 0, 1, NOW(), NOW()),
    (@q_id, 'Managing business accounts and finances', 1, 2, NOW(), NOW()),
    (@q_id, 'Editing photos and marketing videos', 0, 3, NOW(), NOW()),
    (@q_id, 'Tracking job applications and interviews', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which screen gives a quick summary of total receivables, total payables and cash flow?', 'mcq', 1.00, 0.00, NULL, 'The Home Dashboard shows receivables, payables, cash flow, and income and expense at a glance.', 2, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Chart of Accounts', 0, 1, NOW(), NOW()),
    (@q_id, 'Manual Journals', 0, 2, NOW(), NOW()),
    (@q_id, 'Transaction Locking', 0, 3, NOW(), NOW()),
    (@q_id, 'Home Dashboard', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Zoho Books is cloud-based accounting software. What does this mean for the user?', 'mcq', 1.00, 0.00, NULL, 'Data is stored online, so authorised users can log in from a browser or the mobile app.', 3, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Data can be opened only on one office computer', 0, 1, NOW(), NOW()),
    (@q_id, 'The software must be reinstalled every financial year', 0, 2, NOW(), NOW()),
    (@q_id, 'Accounts can be accessed online from different devices', 1, 3, NOW(), NOW()),
    (@q_id, 'Entries can be made only when the internet is switched off', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Where do you update the company name, address and logo in Zoho Books?', 'mcq', 1.00, 0.00, NULL, 'The organization profile holds the core company details, which then appear on transaction PDFs such as invoices.', 4, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Settings > Organization > Profile', 1, 1, NOW(), NOW()),
    (@q_id, 'Sales > Invoices > New Invoice', 0, 2, NOW(), NOW()),
    (@q_id, 'Accountant > Manual Journals', 0, 3, NOW(), NOW()),
    (@q_id, 'Purchases > Bills > New Bill', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What is the Chart of Accounts?', 'mcq', 1.00, 0.00, NULL, 'The Chart of Accounts groups every ledger account under assets, liabilities, equity, income and expenses.', 5, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'A graph that compares monthly sales', 0, 1, NOW(), NOW()),
    (@q_id, 'A list of customers with pending dues', 0, 2, NOW(), NOW()),
    (@q_id, 'A list of all accounts used to record transactions', 1, 3, NOW(), NOW()),
    (@q_id, 'A report of all invoices sent during the year', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which default user role has complete access to all modules, transactions and settings?', 'mcq', 1.00, 0.00, NULL, 'An Admin has full access and can also add users and assign roles to them.', 6, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Staff', 0, 1, NOW(), NOW()),
    (@q_id, 'Admin', 1, 2, NOW(), NOW()),
    (@q_id, 'Timesheet Staff', 0, 3, NOW(), NOW()),
    (@q_id, 'Staff (Assigned Customers Only)', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'You need to record depreciation on office furniture. No cash or bank payment is involved. Which entry should you use?', 'mcq', 1.00, 0.00, NULL, 'Non-cash adjustments such as depreciation are recorded through a Manual Journal, where total debits must equal total credits.', 7, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Payment Received', 0, 1, NOW(), NOW()),
    (@q_id, 'Sales Invoice', 0, 2, NOW(), NOW()),
    (@q_id, 'Purchase Order', 0, 3, NOW(), NOW()),
    (@q_id, 'Manual Journal', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'The office pays Rs 500 in cash for a local taxi on business work. Where should this be recorded?', 'mcq', 1.00, 0.00, NULL, 'Small costs that are paid immediately are recorded in the Expenses module under Purchases.', 8, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Expenses', 1, 1, NOW(), NOW()),
    (@q_id, 'Invoices', 0, 2, NOW(), NOW()),
    (@q_id, 'Quotes', 0, 3, NOW(), NOW()),
    (@q_id, 'Credit Notes', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'In Tally, money received from a customer is entered as a Receipt Voucher. Where is it recorded in Zoho Books?', 'mcq', 1.00, 0.00, NULL, 'Customer receipts go into Payments Received under Sales, and can be applied to one or more invoices.', 9, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Payments Made', 0, 1, NOW(), NOW()),
    (@q_id, 'Payments Received', 1, 2, NOW(), NOW()),
    (@q_id, 'Vendor Credits', 0, 3, NOW(), NOW()),
    (@q_id, 'Purchase Orders', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'An invoice has crossed its due date and the customer has not paid. What status will Zoho Books show?', 'mcq', 1.00, 0.00, NULL, 'Zoho Books changes the status to Overdue once the due date has passed without full payment.', 10, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Draft', 0, 1, NOW(), NOW()),
    (@q_id, 'Paid', 0, 2, NOW(), NOW()),
    (@q_id, 'Overdue', 1, 3, NOW(), NOW()),
    (@q_id, 'Pending Approval', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A business bills the same client the same amount every month. Which feature saves the most time?', 'mcq', 1.00, 0.00, NULL, 'A recurring invoice profile creates the invoice automatically at the chosen frequency, such as weekly or monthly.', 11, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Recurring Invoice', 1, 1, NOW(), NOW()),
    (@q_id, 'Retainer Invoice', 0, 2, NOW(), NOW()),
    (@q_id, 'Delivery Challan', 0, 3, NOW(), NOW()),
    (@q_id, 'Credit Note', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A customer returns goods that were already invoiced. Which document should the seller issue?', 'mcq', 1.00, 0.00, NULL, 'A credit note reduces the amount the customer owes. It can be applied to an invoice or refunded.', 12, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Purchase Order', 0, 1, NOW(), NOW()),
    (@q_id, 'Sales Order', 0, 2, NOW(), NOW()),
    (@q_id, 'Vendor Credit', 0, 3, NOW(), NOW()),
    (@q_id, 'Credit Note', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'You record a bill for goods bought on credit from a vendor. Which balance increases?', 'mcq', 1.00, 0.00, NULL, 'An unpaid vendor bill is money the business owes, so Accounts Payable goes up.', 13, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Accounts Receivable', 0, 1, NOW(), NOW()),
    (@q_id, 'Accounts Payable', 1, 2, NOW(), NOW()),
    (@q_id, 'Sales Income', 0, 3, NOW(), NOW()),
    (@q_id, 'Owner\'s Equity', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'An invoice of Rs 50,000 is not yet due. The customer pays Rs 30,000 now. What will the invoice show?', 'mcq', 1.00, 0.00, NULL, 'Rs 50,000 minus Rs 30,000 leaves Rs 20,000 due. A part payment before the due date changes the status to Partially Paid.', 14, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Balance due Rs 50,000, status Sent', 0, 1, NOW(), NOW()),
    (@q_id, 'Balance due Rs 30,000, status Overdue', 0, 2, NOW(), NOW()),
    (@q_id, 'Balance due Rs 0, status Paid', 0, 3, NOW(), NOW()),
    (@q_id, 'Balance due Rs 20,000, status Partially Paid', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'A business registered in West Bengal sells taxable goods to a customer in Maharashtra. Which GST applies?', 'mcq', 1.00, 0.00, NULL, 'A sale from one state to another is an inter-state supply, so IGST is charged.', 15, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'IGST', 1, 1, NOW(), NOW()),
    (@q_id, 'CGST and SGST', 0, 2, NOW(), NOW()),
    (@q_id, 'CGST only', 0, 3, NOW(), NOW()),
    (@q_id, 'SGST only', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Goods worth Rs 10,000 are sold within the same state at 18% GST. How is the tax split?', 'mcq', 1.00, 0.00, NULL, '18% of Rs 10,000 is Rs 1,800. For a sale within the state it is divided equally between CGST and SGST.', 16, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'IGST Rs 1,800', 0, 1, NOW(), NOW()),
    (@q_id, 'CGST Rs 1,800 and SGST Rs 1,800', 0, 2, NOW(), NOW()),
    (@q_id, 'CGST Rs 900 and SGST Rs 900', 1, 3, NOW(), NOW()),
    (@q_id, 'CGST Rs 1,200 and SGST Rs 600', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'Which GST return contains the details of outward supplies (sales)?', 'mcq', 1.00, 0.00, NULL, 'GSTR-1 reports outward supplies. Zoho Books can push these transactions to the GST portal for filing.', 17, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'GSTR-1', 1, 1, NOW(), NOW()),
    (@q_id, 'GSTR-2B', 0, 2, NOW(), NOW()),
    (@q_id, 'Form 16', 0, 3, NOW(), NOW()),
    (@q_id, 'Form 26AS', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What does Part B of an e-way bill contain?', 'mcq', 1.00, 0.00, NULL, 'Part A covers the parties and the goods. Part B covers transport details such as the vehicle number.', 18, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Bank account details of the seller', 0, 1, NOW(), NOW()),
    (@q_id, 'HSN code and value of the goods', 0, 2, NOW(), NOW()),
    (@q_id, 'GSTIN of the recipient', 0, 3, NOW(), NOW()),
    (@q_id, 'Transport details such as vehicle number', 1, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'After closing the accounts for March, you want to stop anyone from changing old entries. Which feature should you use?', 'mcq', 1.00, 0.00, NULL, 'Transaction Locking stops users from adding, editing or deleting transactions dated before the lock date.', 19, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'Bank Rules', 0, 1, NOW(), NOW()),
    (@q_id, 'Transaction Locking', 1, 2, NOW(), NOW()),
    (@q_id, 'Recurring Bills', 0, 3, NOW(), NOW()),
    (@q_id, 'Customer Portal', 0, 4, NOW(), NOW());
INSERT INTO `employability_questions` (`employability_test_id`, `question_set_id`, `question`, `question_type`, `marks`, `negative_marks`, `time_limit`, `explanation`, `sort_order`, `created_at`, `updated_at`) VALUES (@test_id, NULL, 'What is the purpose of bank reconciliation in Zoho Books?', 'mcq', 1.00, 0.00, NULL, 'Reconciliation checks that the transactions in the books agree with the bank statement and highlights any differences.', 20, NOW(), NOW());
SET @q_id = LAST_INSERT_ID();
INSERT INTO `employability_answers` (`question_id`, `option_text`, `is_correct`, `sort_order`, `created_at`, `updated_at`) VALUES
    (@q_id, 'To apply for a new business loan', 0, 1, NOW(), NOW()),
    (@q_id, 'To change the GST rate on old invoices', 0, 2, NOW(), NOW()),
    (@q_id, 'To match recorded entries with the bank statement', 1, 3, NOW(), NOW()),
    (@q_id, 'To send payment reminders to all customers', 0, 4, NOW(), NOW());

COMMIT;
