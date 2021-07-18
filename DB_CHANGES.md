
### End of Job Benefit
Add a new column to hr_all_given_benefits - Rakib 2021-07-08
✅ UAT ✅ Live 
```sql
ALTER TABLE hr_all_given_benefits ADD total_amount float DEFAULT 0 null after death_benefits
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
