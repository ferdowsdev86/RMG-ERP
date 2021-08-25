### Shift
Add a new column to hr_shift table 
```sql
ALTER TABLE hr_shift ADD hr_default_break_start time DEFAULT null null after hr_shift_break_time
```

### End of Job Benefit
Add a new column to hr_all_given_benefits - Rakib 2021-07-08
✅ UAT ✅ Live 
```sql
ALTER TABLE hr_all_given_benefits ADD total_amount float DEFAULT 0 null after death_benefits
```
### Maternoty Leave
Add unit_id and employee_history column in hr_maternity_leave table
```sql
ALTER TABLE hr_maternity_leave ADD unit_id integer(11) DEFAULT null null after associate_id
ALTER TABLE hr_maternity_leave ADD employee_history longtext DEFAULT null null after complete_status
```
### Maternity Audit
Add maternity audit table - Rakib 2021-07-13
```sql
CREATE TABLE `hr_maternity_audit` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `hr_maternity_leave_id` bigint(20) DEFAULT NULL,
  `status` int(1) DEFAULT 0 COMMENT '0 = not done 1= accepted 2 = rejected',
  `comment` mediumtext DEFAULT NULL,
  `audit_date` date DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
```

### End of Job Audit
Add end of job audit table - Rakib 2021-07-13
```sql
CREATE TABLE hr_end_of_job_audit (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `hr_end_of_job_id` bigint(20) DEFAULT NULL,
  `status` int(1) DEFAULT 0 COMMENT '0 = not done 1= accepted 2 = rejected',
  `comment` mediumtext DEFAULT NULL,
  `audit_date` date DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
```

### MMR Settings
Add mmr_settings table -Rakib 2021-07-14
```sql
CREATE TABLE erpm.hr_mmr_settings (
	id bigint(20) auto_increment NOT NULL,
	operator_subsections LONGTEXT DEFAULT NULL NULL,
	rules LONGTEXT DEFAULT NULL NULL,
	unit_id varchar(30) DEFAULT NULL NULL,
	title varchar(100) NULL,
	created_by bigint(20) DEFAULT NULL NULL,
	created_at timestamp DEFAULT current_timestamp() NULL,
	updated_at timestamp DEFAULT current_timestamp() on update current_timestamp() NULL,
	CONSTRAINT hr_mmr_settings_pk PRIMARY KEY (id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;
```

### Table for FCL
Add hr_attendance_fcl table - Rakib 2021-08-22
```sql
-- suadmin_erp.hr_attendance_fcl definition

CREATE TABLE `hr_attendance_fcl` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `as_id` int(11) NOT NULL,
  `in_date` date DEFAULT NULL,
  `in_time` timestamp NULL DEFAULT NULL,
  `out_time` timestamp NULL DEFAULT NULL,
  `hr_shift_code` varchar(128) DEFAULT NULL,
  `remarks` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` varchar(10) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ot_hour` float(8,3) NOT NULL DEFAULT '0.000',
  `late_status` tinyint(4) DEFAULT NULL,
  `line_id` int(11) DEFAULT NULL,
  `in_unit` int(11) DEFAULT NULL,
  `out_unit` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hr_attendance_fcl_UN` (`as_id`,`in_date`),
  KEY `hr_attendance_fcl_in_date_IDX` (`in_date`) USING BTREE,
  KEY `hr_attendance_fcl_ot_hour_IDX` (`ot_hour`) USING BTREE,
  KEY `hr_attendance_fcl_in_time_IDX` (`in_time`) USING BTREE,
  KEY `hr_attendance_fcl_out_time_IDX` (`out_time`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```
