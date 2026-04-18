ALTER TABLE `#__e4jconnect_pricelabs_jobs`
MODIFY `command` mediumblob DEFAULT NULL COMMENT 'The serialized object for the requests to execute',
MODIFY `results` mediumblob DEFAULT NULL COMMENT 'The execution results';