--
-- PostgreSQL database dump
--


-- Dumped from database version 16.16 (Ubuntu 16.16-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.16 (Ubuntu 16.16-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: administrator; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA administrator;


--
-- Name: assessment; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA assessment;


--
-- Name: drone; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA drone;


--
-- Name: facility; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA facility;


--
-- Name: lesen; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA lesen;


--
-- Name: marris; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA marris;


--
-- Name: staff; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA staff;


--
-- Name: topology; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA topology;


--
-- Name: SCHEMA topology; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON SCHEMA topology IS 'PostGIS Topology schema';


--
-- Name: waste; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA waste;


--
-- Name: postgis; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis WITH SCHEMA public;


--
-- Name: EXTENSION postgis; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION postgis IS 'PostGIS geometry and geography spatial types and functions';


--
-- Name: postgis_raster; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis_raster WITH SCHEMA public;


--
-- Name: EXTENSION postgis_raster; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION postgis_raster IS 'PostGIS raster types and functions';


--
-- Name: postgis_topology; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS postgis_topology WITH SCHEMA topology;


--
-- Name: EXTENSION postgis_topology; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION postgis_topology IS 'PostGIS topology spatial types and functions';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: admin_user; Type: TABLE; Schema: administrator; Owner: -
--

CREATE TABLE administrator.admin_user (
    user_id bigint NOT NULL,
    category character varying(255) NOT NULL,
    username character varying(255) NOT NULL,
    first_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    mobile_phone character varying(255) NOT NULL,
    contact_no character varying(255) NOT NULL,
    last_update timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    last_login timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    department_id bigint NOT NULL
);


--
-- Name: admin_user_user_id_seq; Type: SEQUENCE; Schema: administrator; Owner: -
--

CREATE SEQUENCE administrator.admin_user_user_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: admin_user_user_id_seq; Type: SEQUENCE OWNED BY; Schema: administrator; Owner: -
--

ALTER SEQUENCE administrator.admin_user_user_id_seq OWNED BY administrator.admin_user.user_id;


--
-- Name: audit_trails; Type: TABLE; Schema: administrator; Owner: -
--

CREATE TABLE administrator.audit_trails (
    audit_id bigint NOT NULL,
    username character varying(250) NOT NULL,
    email character varying(250) NOT NULL,
    ip_address character varying(255),
    access_date date NOT NULL,
    access_time time(0) without time zone NOT NULL,
    activity character varying(150) NOT NULL,
    pbt character varying(50) NOT NULL
);


--
-- Name: audit_trails_audit_id_seq; Type: SEQUENCE; Schema: administrator; Owner: -
--

CREATE SEQUENCE administrator.audit_trails_audit_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: audit_trails_audit_id_seq; Type: SEQUENCE OWNED BY; Schema: administrator; Owner: -
--

ALTER SEQUENCE administrator.audit_trails_audit_id_seq OWNED BY administrator.audit_trails.audit_id;


--
-- Name: penilaian_shp; Type: TABLE; Schema: assessment; Owner: -
--

CREATE TABLE assessment.penilaian_shp (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    gid bigint,
    bil character varying(254),
    no_akaun character varying(254),
    no_akaun_l character varying(254),
    luas_bgnn boolean,
    luas_tanah boolean,
    ruj_fail character varying(254),
    no_lot character varying(254),
    no_hkmlk character varying(254),
    almt_hrt character varying(254),
    jln_hrt character varying(254),
    kwsn_hrt character varying(254),
    dae_hrt character varying(254),
    pskd_hrt character varying(254),
    neg_hrt character varying(254),
    nam_pmlk character varying(254),
    almt_pmlk character varying(254),
    jln_pmlk character varying(254),
    kwsn_pmlk character varying(254),
    dae_pmlk character varying(254),
    pskd_pmlk character varying(254),
    neg_pmlk character varying(254),
    kadar character varying(254),
    nilai_thn character varying(254),
    catatan character varying(254),
    cukai_tak character varying(254),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat numeric,
    long numeric,
    kod_taman character varying(254),
    kod_mukim character varying(254),
    kod_daerah bigint,
    kod_negeri bigint,
    crtd_by character varying(254),
    crtd_date character varying(254),
    updt_by character varying(254),
    updt_date character varying(254),
    kate_tak character varying(254),
    kod_kate character varying(254),
    kod_skate character varying(254),
    skate_tak character varying(254),
    remark character varying(254)
);


--
-- Name: Penilaian_id_seq; Type: SEQUENCE; Schema: assessment; Owner: -
--

CREATE SEQUENCE assessment."Penilaian_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Penilaian_id_seq; Type: SEQUENCE OWNED BY; Schema: assessment; Owner: -
--

ALTER SEQUENCE assessment."Penilaian_id_seq" OWNED BY assessment.penilaian_shp.id;


--
-- Name: dashboard_kategori_premis_taksiran; Type: TABLE; Schema: assessment; Owner: -
--

CREATE TABLE assessment.dashboard_kategori_premis_taksiran (
);


--
-- Name: dashboard_penilaian_lokasi; Type: TABLE; Schema: assessment; Owner: -
--

CREATE TABLE assessment.dashboard_penilaian_lokasi (
);


--
-- Name: no_akaun_list; Type: TABLE; Schema: assessment; Owner: -
--

CREATE TABLE assessment.no_akaun_list (
    no_akaun text,
    lat numeric,
    lon numeric
);


--
-- Name: drone_file_forms; Type: TABLE; Schema: drone; Owner: -
--

CREATE TABLE drone.drone_file_forms (
    drone_id bigint NOT NULL,
    model_drone character varying(200),
    camera_model character varying(200),
    altitude character varying(200),
    disclaimer character varying(200),
    date character varying(90),
    "time" character varying(90),
    location character varying(200),
    contact_person character varying(50),
    description character varying(150),
    contact_number character varying(80)
);


--
-- Name: drone_file_forms_drone_id_seq; Type: SEQUENCE; Schema: drone; Owner: -
--

CREATE SEQUENCE drone.drone_file_forms_drone_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: drone_file_forms_drone_id_seq; Type: SEQUENCE OWNED BY; Schema: drone; Owner: -
--

ALTER SEQUENCE drone.drone_file_forms_drone_id_seq OWNED BY drone.drone_file_forms.drone_id;


--
-- Name: Mukim_MDBG; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility."Mukim_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,4326),
    "MUKIM" character varying(50),
    "KOD_MUK" character varying(2),
    "KOD_DAE" character varying(3),
    "KOD_NEG" character varying(2),
    "LUAS_KM2" double precision,
    "LUAS_HA" double precision,
    "LUAS_AC" double precision,
    "OBJ_ID" character varying(10)
);


--
-- Name: Mukim_MDBG_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility."Mukim_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Mukim_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility."Mukim_MDBG_id_seq" OWNED BY facility."Mukim_MDBG".id;


--
-- Name: booking_sessions; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.booking_sessions (
    session_id bigint NOT NULL,
    booking_date date NOT NULL,
    booking_name character(50) NOT NULL,
    slot_1 boolean,
    slot_2 boolean,
    slot_3 boolean,
    slot_4 boolean,
    slot_5 boolean,
    slot_6 boolean,
    slot_7 boolean,
    slot_8 boolean,
    slot_9 boolean,
    slot_10 boolean,
    slot_11 boolean,
    slot_12 boolean
);


--
-- Name: booking_sessions_session_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.booking_sessions_session_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: booking_sessions_session_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.booking_sessions_session_id_seq OWNED BY facility.booking_sessions.session_id;


--
-- Name: bookings; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.bookings (
    book_id bigint NOT NULL,
    layer_id integer NOT NULL,
    book_description character(255) NOT NULL,
    book_remarks character(255) NOT NULL,
    book_date date NOT NULL,
    session_id bigint NOT NULL
);


--
-- Name: bookings_book_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.bookings_book_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bookings_book_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.bookings_book_id_seq OWNED BY facility.bookings.book_id;


--
-- Name: enforcer; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.enforcer (
    enforcer_id bigint NOT NULL,
    code character varying(20) NOT NULL,
    name character varying(50) NOT NULL,
    address character varying(250) NOT NULL,
    contract_no character varying(250),
    register_date date NOT NULL,
    email character varying(50),
    password character varying(50) NOT NULL,
    pic_id bigint NOT NULL,
    type_id bigint NOT NULL,
    user_id bigint NOT NULL,
    active boolean NOT NULL
);


--
-- Name: enforcer_enforcer_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.enforcer_enforcer_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: enforcer_enforcer_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.enforcer_enforcer_id_seq OWNED BY facility.enforcer.enforcer_id;


--
-- Name: enforcer_pic; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.enforcer_pic (
    pic_id bigint NOT NULL,
    name character varying(50) NOT NULL,
    contact_no character varying(20) NOT NULL,
    contract_no character varying(20) NOT NULL
);


--
-- Name: enforcer_pic_pic_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.enforcer_pic_pic_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: enforcer_pic_pic_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.enforcer_pic_pic_id_seq OWNED BY facility.enforcer_pic.pic_id;


--
-- Name: harta_shp; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.harta_shp (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    mukim_hrt character varying(254),
    lat character varying(254),
    long character varying(254),
    jenis_hrt character varying(254),
    nilai_sms character varying(254),
    no_geran character varying(254),
    field_2 character varying(254)
);


--
-- Name: harta_shp_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.harta_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: harta_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.harta_shp_id_seq OWNED BY facility.harta_shp.id;


--
-- Name: lampu_jalan_shp; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.lampu_jalan_shp (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    jns_lampu character varying(100),
    bil_lampu character varying(100),
    nama_jalan character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: lampu_jalan_shp_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.lampu_jalan_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: lampu_jalan_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.lampu_jalan_shp_id_seq OWNED BY facility.lampu_jalan_shp.id;


--
-- Name: lampu_lat_long; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.lampu_lat_long (
    id integer,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    jns_lampu character varying(100),
    "BIL_LAMPU" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    lat double precision,
    long double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: letak_kenderaan_shp; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.letak_kenderaan_shp (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    no_petak character varying(100),
    nam_jln character varying(100),
    nam_tmn character varying(50),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    lat double precision,
    long double precision
);


--
-- Name: letak_kenderaan_shp_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.letak_kenderaan_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: letak_kenderaan_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.letak_kenderaan_shp_id_seq OWNED BY facility.letak_kenderaan_shp.id;


--
-- Name: location_types; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.location_types (
    type_id bigint NOT NULL,
    description character varying(50) NOT NULL
);


--
-- Name: location_types_type_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.location_types_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: location_types_type_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.location_types_type_id_seq OWNED BY facility.location_types.type_id;


--
-- Name: padang_shp; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.padang_shp (
);


--
-- Name: parking_lat_long; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.parking_lat_long (
);


--
-- Name: public_location; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.public_location (
    location_id bigint NOT NULL,
    name character varying(50) NOT NULL,
    address character varying(255) NOT NULL,
    longitude double precision NOT NULL,
    latitude double precision NOT NULL,
    picture_name character varying(50),
    landarea_name double precision NOT NULL,
    ownership character varying(50),
    enforcer_id bigint NOT NULL,
    user_id bigint NOT NULL,
    type_id bigint NOT NULL,
    active boolean NOT NULL
);


--
-- Name: public_location_location_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.public_location_location_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: public_location_location_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.public_location_location_id_seq OWNED BY facility.public_location.location_id;


--
-- Name: tambah_letak_kenderaan; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.tambah_letak_kenderaan (
    id integer,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    no_petak character varying(100),
    nam_jln character varying(100),
    nam_tmn character varying(50),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    latitude double precision,
    longitude double precision
);


--
-- Name: tanah_lapang_shp; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.tanah_lapang_shp (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,3384),
    aktiviti character varying(50),
    aktiviti2 character varying(50),
    no_lot character varying(15),
    mukim character varying(50),
    daerah character varying(50),
    luashek double precision,
    "LuasM²" character varying(50),
    sts_warta character varying(100),
    "NWARTA" character varying(50),
    "TRKHW" date,
    "T_Prmhn" date,
    "No_Fail" character varying(50),
    n_lokasi character varying(100),
    "Ppn_Tnda" character varying(50),
    "Catatan" character varying(250),
    "No_Ruj_PDT" character varying(50),
    "Status_Ter" character varying(50),
    "Kategori" character varying(30),
    "Tahun" character varying(10),
    "No_Pelan" character varying(50),
    kod_mukim character varying(10)
);


--
-- Name: tanah_lapang_shp_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.tanah_lapang_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tanah_lapang_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.tanah_lapang_shp_id_seq OWNED BY facility.tanah_lapang_shp.id;


--
-- Name: task_assigns; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.task_assigns (
    assign_id bigint NOT NULL,
    task_description character varying(50) NOT NULL,
    task_name character varying(50) NOT NULL,
    img_before character varying(50),
    expected_date date NOT NULL,
    assign_time time(0) without time zone NOT NULL,
    enforcer_id bigint NOT NULL,
    location_id bigint NOT NULL,
    user_id bigint NOT NULL,
    active boolean NOT NULL
);


--
-- Name: task_assigns_assign_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.task_assigns_assign_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: task_assigns_assign_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.task_assigns_assign_id_seq OWNED BY facility.task_assigns.assign_id;


--
-- Name: taskforce_categories; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.taskforce_categories (
    type_id bigint NOT NULL,
    description character varying(250) NOT NULL
);


--
-- Name: taskforce_categories_type_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.taskforce_categories_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: taskforce_categories_type_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.taskforce_categories_type_id_seq OWNED BY facility.taskforce_categories.type_id;


--
-- Name: update_task; Type: TABLE; Schema: facility; Owner: -
--

CREATE TABLE facility.update_task (
    update_id bigint NOT NULL,
    update_longitude double precision,
    update_latitude double precision,
    update_description character varying(250) NOT NULL,
    img_update character varying(50),
    completion_date date,
    assign_id bigint,
    update_time time(0) without time zone NOT NULL
);


--
-- Name: update_task_update_id_seq; Type: SEQUENCE; Schema: facility; Owner: -
--

CREATE SEQUENCE facility.update_task_update_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: update_task_update_id_seq; Type: SEQUENCE OWNED BY; Schema: facility; Owner: -
--

ALTER SEQUENCE facility.update_task_update_id_seq OWNED BY facility.update_task.update_id;


--
-- Name: pelesenan_shp; Type: TABLE; Schema: lesen; Owner: -
--

CREATE TABLE lesen.pelesenan_shp (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    gid bigint,
    bil numeric,
    remark character varying(10),
    nam_syrkt character varying(100),
    no_daftar character varying(100),
    no_akaun character varying(100),
    kete_lesen character varying(254),
    lok_syrkt character varying(100),
    ruj_fail character varying(100),
    almt_syrkt character varying(100),
    jln_syrkt character varying(100),
    kwsn_syrkt character varying(100),
    dae_syrkt character varying(100),
    pskd_syrkt character varying(100),
    neg_syrkt character varying(100),
    nam_pmlk character varying(100),
    almt_pmlk character varying(100),
    jln_pmlk character varying(100),
    kwsn_pmlk character varying(100),
    dae_pmlk character varying(100),
    pskd_pmlk character varying(100),
    neg_pmlk character varying(100),
    no_tel character varying(100),
    no_kp character varying(100),
    trkh_mula date,
    trkh_tmt date,
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat numeric,
    long numeric,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    updt_date character varying(50),
    updt_by character varying(50),
    crtd_date character varying(50),
    crtd_by character varying(50),
    kod_kate character varying(100),
    kate_lsn character varying(100),
    kod_skate character varying(100),
    skate_lsn character varying(100)
);


--
-- Name: pelesenan_id_seq; Type: SEQUENCE; Schema: lesen; Owner: -
--

CREATE SEQUENCE lesen.pelesenan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pelesenan_id_seq; Type: SEQUENCE OWNED BY; Schema: lesen; Owner: -
--

ALTER SEQUENCE lesen.pelesenan_id_seq OWNED BY lesen.pelesenan_shp.id;


--
-- Name: penambahan_lesen; Type: TABLE; Schema: lesen; Owner: -
--

CREATE TABLE lesen.penambahan_lesen (
    lesen_id bigint NOT NULL,
    nam_syrkt character varying(250) NOT NULL,
    no_daftar character varying(250) NOT NULL,
    no_akaun character varying(250) NOT NULL,
    kete_lesen character varying(250),
    lok_syrkt character varying(250),
    almt_syrkt character varying(250),
    jln_syrkt character varying(250),
    kwsn_syrkt character varying(250),
    dae_syrkt character varying(250),
    pskd_syrkt character varying(250),
    neg_syrkt character varying(250),
    nam_pmlk character varying(250),
    almt_pmlk character varying(250),
    jln_pmlk character varying(250),
    kwsn_pmlk character varying(250),
    dae_pmlk character varying(250),
    pskd_pmlk character varying(250),
    neg_pmlk character varying(250),
    no_tel character varying(250),
    no_kp character varying(250),
    gambar_1 character varying(250),
    gambar_2 character varying(250),
    trkh_mula date,
    trkh_tmt date,
    lat double precision NOT NULL,
    long double precision NOT NULL
);


--
-- Name: penambahan_lesen_lesen_id_seq; Type: SEQUENCE; Schema: lesen; Owner: -
--

CREATE SEQUENCE lesen.penambahan_lesen_lesen_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: penambahan_lesen_lesen_id_seq; Type: SEQUENCE OWNED BY; Schema: lesen; Owner: -
--

ALTER SEQUENCE lesen.penambahan_lesen_lesen_id_seq OWNED BY lesen.penambahan_lesen.lesen_id;


--
-- Name: Jln_marris_JRB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Jln_marris_JRB" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,4326),
    "OBJ_ID" character varying(100),
    "NO_JLN" character varying(50),
    "NAM_JLN" character varying(254),
    "NAM_TMN" character varying(254),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "LBR_JLN" double precision,
    "PJG_JLN" double precision,
    "LBR_BH_KI" double precision,
    "JNS_BH_KI" character varying(100),
    "LBR_LKG_KI" double precision,
    "JNS_LKG_KI" character varying(100),
    "BTK_LKG_KI" character varying(100),
    "LBR_BH_KA" double precision,
    "JNS_BH_KA" character varying(100),
    "LBR_LKG_KA" double precision,
    "JNS_LKG_KA" character varying(100),
    "BTK_LKG_KA" character varying(100),
    "LBR_RZB" double precision,
    "LAT_MULA" double precision,
    "LONG_MULA" double precision,
    "LAT_AKHIR" double precision,
    "LONG_AKHIR" double precision,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Jln_marris_JRB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Jln_marris_JRB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Jln_marris_JRB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Jln_marris_JRB_id_seq" OWNED BY marris."Jln_marris_JRB".id;


--
-- Name: Jln_marris_PLB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Jln_marris_PLB" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,4326),
    "OBJ_ID" character varying(100),
    "NAM_TMN" character varying(254),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "THN_DAF" character varying(100),
    "LBR_JLN" double precision,
    "PJG_JLN" double precision,
    "LBR_BH_KI" double precision,
    "JNS_BH_KI" character varying(100),
    "LBR_LKG_KI" double precision,
    "JNS_LKG_KI" character varying(100),
    "BTK_LKG_KI" character varying(100),
    "LBR_BH_KA" double precision,
    "JNS_BH_KA" character varying(100),
    "LBR_LKG_KA" double precision,
    "JNS_LKG_KA" character varying(100),
    "BTK_LKG_KA" character varying(100),
    "LBR_RZB" double precision,
    "LAT_MULA" double precision,
    "LONG_MULA" double precision,
    "LAT_AKHIR" double precision,
    "LONG_AKHIR" double precision,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "CRTD_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Jln_marris_PLB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Jln_marris_PLB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Jln_marris_PLB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Jln_marris_PLB_id_seq" OWNED BY marris."Jln_marris_PLB".id;


--
-- Name: Pt_Akhir_JRB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Akhir_JRB" (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    "OBJ_ID" character varying(100),
    "NO_JLN" character varying(100),
    "NAM_JLN" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "LATITUDE" double precision,
    "LONGITUDE" double precision,
    "GAMBAR_1" character varying(100),
    "GAMBAR_2" character varying(100),
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Pt_Akhir_JRB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Akhir_JRB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Akhir_JRB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Akhir_JRB_id_seq" OWNED BY marris."Pt_Akhir_JRB".id;


--
-- Name: Pt_Akhir_PLB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Akhir_PLB" (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    "OBJ_ID" character varying(100),
    "NAM_KWSN" character varying(100),
    "THN_DAFTAR" character varying(100),
    "PHK_KUASA" character varying(100),
    "PGSA_TPT" character varying(100),
    "JKPM" character varying(100),
    "LATITUDE" double precision,
    "LONGITUDE" double precision,
    "GAMBAR_1" character varying(100),
    "GAMBAR_2" character varying(100),
    "KOD_TAMAN" character varying(50),
    "KOD_DAERAH" character varying(100),
    "KOD_MUKIM" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Pt_Akhir_PLB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Akhir_PLB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Akhir_PLB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Akhir_PLB_id_seq" OWNED BY marris."Pt_Akhir_PLB".id;


--
-- Name: Pt_Amaran; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Amaran" (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "JNS_PT" character varying(100),
    "KANDUNGAN" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: Pt_Amaran_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Amaran_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Amaran_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Amaran_id_seq" OWNED BY marris."Pt_Amaran".id;


--
-- Name: Pt_Arah; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Arah" (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "JNS_PT" character varying(100),
    "KANDUNGAN" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: Pt_Arah_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Arah_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Arah_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Arah_id_seq" OWNED BY marris."Pt_Arah".id;


--
-- Name: Pt_Mula_JRB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Mula_JRB" (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    "OBJ_ID" character varying(100),
    "NO_JLN" character varying(100),
    "NAM_JLN" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "LATITUDE" double precision,
    "LONGITUDE" double precision,
    "GAMBAR_1" character varying(100),
    "GAMBAR_2" character varying(100),
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Pt_Mula_JRB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Mula_JRB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Mula_JRB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Mula_JRB_id_seq" OWNED BY marris."Pt_Mula_JRB".id;


--
-- Name: Pt_Mula_PLB; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Mula_PLB" (
    id integer NOT NULL,
    geom public.geometry(Point,4326),
    "OBJ_ID" character varying(100),
    "NAM_KWSN" character varying(100),
    "THN_DAFTAR" character varying(100),
    "PHK_KUASA" character varying(100),
    "PGSA_TPT" character varying(100),
    "JKPM" character varying(100),
    "LATITUDE" double precision,
    "LONGITUDE" double precision,
    "GAMBAR_1" character varying(100),
    "GAMBAR_2" character varying(100),
    "KOD_TAMAN" character varying(50),
    "KOD_DAERAH" character varying(100),
    "KOD_MUKIM" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "REMARKS" character varying(100)
);


--
-- Name: Pt_Mula_PLB_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Mula_PLB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Mula_PLB_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Mula_PLB_id_seq" OWNED BY marris."Pt_Mula_PLB".id;


--
-- Name: Pt_Nm_Jln; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Nm_Jln" (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: Pt_Nm_Jln_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Nm_Jln_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Nm_Jln_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Nm_Jln_id_seq" OWNED BY marris."Pt_Nm_Jln".id;


--
-- Name: Pt_Nm_Tmn; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris."Pt_Nm_Tmn" (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "NAM_TMN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "BATCH" character varying(50)
);


--
-- Name: Pt_Nm_Tmn_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris."Pt_Nm_Tmn_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Pt_Nm_Tmn_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris."Pt_Nm_Tmn_id_seq" OWNED BY marris."Pt_Nm_Tmn".id;


--
-- Name: bonggol; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.bonggol (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "JNS_BONG" character varying(100),
    nama_jalan character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    latitude double precision,
    longitude double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: bonggol_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris.bonggol_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bonggol_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris.bonggol_id_seq OWNED BY marris.bonggol.id;


--
-- Name: bonggol_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.bonggol_shp (
    id integer,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    jns_bong character varying(100),
    nam_jln character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    pic character varying(50),
    ilid bigint,
    ilprimtype bigint,
    ilregd double precision,
    illasd double precision,
    ilgrp character varying(254),
    ilctitle character varying(254),
    ilss character varying(254),
    iltregd double precision,
    iltlasd double precision,
    iltype double precision,
    ilfpath character varying(254),
    ilfname character varying(254),
    ilstitle character varying(254),
    ilsdata character varying(254),
    ilutitle character varying(254),
    iludata character varying(254),
    ildtitle character varying(254),
    ilddata character varying(254),
    ilititle character varying(254),
    ilidata character varying(254),
    iltx double precision,
    ilty double precision,
    iltz double precision,
    ilrx double precision,
    ilry double precision,
    ilrz double precision,
    ilsx double precision,
    ilsy double precision,
    ilsz double precision,
    illon double precision,
    illat double precision,
    ilhig double precision,
    ilzone character varying(254),
    ilofsx bigint,
    ilofsy bigint,
    ilvld bigint,
    ilorgid bigint,
    ilorglyr character varying(254),
    iltrsp bigint,
    illength double precision,
    ilarea double precision,
    ilmovie character varying(254),
    ilframeno bigint,
    ilfmpath character varying(254),
    ilfmname character varying(254),
    ilmframe1 bigint,
    ilmprojt1 bigint,
    ilmsrx1 bigint,
    ilmsry1 bigint,
    ilmframe2 bigint,
    ilmprojt2 bigint,
    ilmsrx2 bigint,
    ilmsry2 bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    nam_tmn character varying(100),
    batch character varying(50)
);


--
-- Name: jrb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.jrb_shp (
    id integer,
    geom public.geometry(MultiLineString,4326),
    obj_id character varying(100),
    no_jln character varying(50),
    nam_jln character varying(254),
    nam_tmn character varying(254),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    jns_jln character varying(100),
    bil_lrg character varying(100),
    phk_kuasa character varying(100),
    lbr_jln double precision,
    pjg_jln double precision,
    lbr_bh_ki double precision,
    jns_bh_ki character varying(100),
    lbr_lkg_ki double precision,
    jns_lkg_ki character varying(100),
    btk_lkg_ki character varying(100),
    lbr_bh_ka double precision,
    jns_bh_ka character varying(100),
    lbr_lkg_ka double precision,
    jns_lkg_ka character varying(100),
    btk_lkg_ka character varying(100),
    lbr_rzb double precision,
    lat_mula double precision,
    long_mula double precision,
    lat_akhir double precision,
    long_akhir double precision,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    remarks character varying(100)
);


--
-- Name: lampu_jalan; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.lampu_jalan (
    id integer NOT NULL,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "JNS_LAMPU" character varying(100),
    "BIL_LAMPU" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: lampu_jalan_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris.lampu_jalan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: lampu_jalan_id_seq; Type: SEQUENCE OWNED BY; Schema: marris; Owner: -
--

ALTER SEQUENCE marris.lampu_jalan_id_seq OWNED BY marris.lampu_jalan.id;


--
-- Name: papan_tanda; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.papan_tanda (
    tanda_id bigint NOT NULL,
    nama_jalan character varying(100),
    jenis_papan_tanda character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    latitude double precision,
    longitude double precision,
    geom public.geometry(PointZM,4326)
);


--
-- Name: papan_tanda_tanda_id_seq; Type: SEQUENCE; Schema: marris; Owner: -
--

CREATE SEQUENCE marris.papan_tanda_tanda_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: plb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.plb_shp (
    id integer,
    geom public.geometry(MultiLineString,4326),
    obj_id character varying(100),
    nam_tmn character varying(254),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    jns_jln character varying(100),
    bil_lrg character varying(100),
    phk_kuasa character varying(100),
    thn_daf character varying(100),
    lbr_jln double precision,
    pjg_jln double precision,
    lbr_bh_ki double precision,
    jns_bh_ki character varying(100),
    lbr_lkg_ki double precision,
    jns_lkg_ki character varying(100),
    btk_lkg_ki character varying(100),
    lbr_bh_ka double precision,
    jns_bh_ka character varying(100),
    lbr_lkg_ka double precision,
    jns_lkg_ka character varying(100),
    btk_lkg_ka character varying(100),
    lbr_rzb double precision,
    lat_mula double precision,
    long_mula double precision,
    lat_akhir double precision,
    long_akhir double precision,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    crtd_date character varying(50),
    remarks character varying(100)
);


--
-- Name: pt_akhir_jrb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_akhir_jrb_shp (
    id integer,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    no_jln character varying(100),
    nam_jln character varying(100),
    jns_jln character varying(100),
    bil_lrg character varying(100),
    phk_kuasa character varying(100),
    latitude double precision,
    longitude double precision,
    gambar_1 character varying(100),
    gambar_2 character varying(100),
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    remarks character varying(100)
);


--
-- Name: pt_akhir_plb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_akhir_plb_shp (
    id integer,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    nam_kwsn character varying(100),
    thn_daftar character varying(100),
    phk_kuasa character varying(100),
    pgsa_tpt character varying(100),
    jkpm character varying(100),
    latitude double precision,
    longitude double precision,
    gambar_1 character varying(100),
    gambar_2 character varying(100),
    kod_taman character varying(50),
    kod_daerah character varying(100),
    kod_mukim character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    remarks character varying(100)
);


--
-- Name: pt_amaran_lat_long; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_amaran_lat_long (
    id integer,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    jns_pt character varying(100),
    "KANDUNGAN" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    lat double precision,
    long double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: pt_amaran_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_amaran_shp (
    id integer,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    jns_pt character varying(100),
    kandungan character varying(100),
    nam_jln character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    pic character varying(50),
    ilid bigint,
    ilprimtype bigint,
    ilregd double precision,
    illasd double precision,
    ilgrp character varying(254),
    ilctitle character varying(254),
    ilss character varying(254),
    iltregd double precision,
    iltlasd double precision,
    iltype double precision,
    ilfpath character varying(254),
    ilfname character varying(254),
    ilstitle character varying(254),
    ilsdata character varying(254),
    ilutitle character varying(254),
    iludata character varying(254),
    ildtitle character varying(254),
    ilddata character varying(254),
    ilititle character varying(254),
    ilidata character varying(254),
    iltx double precision,
    ilty double precision,
    iltz double precision,
    ilrx double precision,
    ilry double precision,
    ilrz double precision,
    ilsx double precision,
    ilsy double precision,
    ilsz double precision,
    illon double precision,
    illat double precision,
    ilhig double precision,
    ilzone character varying(254),
    ilofsx bigint,
    ilofsy bigint,
    ilvld bigint,
    ilorgid bigint,
    ilorglyr character varying(254),
    iltrsp bigint,
    illength double precision,
    ilarea double precision,
    ilmovie character varying(254),
    ilframeno bigint,
    ilfmpath character varying(254),
    ilfmname character varying(254),
    ilmframe1 bigint,
    ilmprojt1 bigint,
    ilmsrx1 bigint,
    ilmsry1 bigint,
    ilmframe2 bigint,
    ilmprojt2 bigint,
    ilmsrx2 bigint,
    ilmsry2 bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    nam_tmn character varying(100),
    batch character varying(50)
);


--
-- Name: pt_arah_lat_long; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_arah_lat_long (
    id integer,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    "JNS_PT" character varying(100),
    "KANDUNGAN" character varying(100),
    "NAM_JLN" character varying(100),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "GAMBAR_1" character varying(254),
    "GAMBAR_2" character varying(254),
    "LAT" double precision,
    "LONG" double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: pt_arah_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_arah_shp (
    id integer,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    jns_pt character varying(100),
    kandungan character varying(100),
    nam_jln character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    pic character varying(50),
    ilid bigint,
    ilprimtype bigint,
    ilregd double precision,
    illasd double precision,
    ilgrp character varying(254),
    ilctitle character varying(254),
    ilss character varying(254),
    iltregd double precision,
    iltlasd double precision,
    iltype double precision,
    ilfpath character varying(254),
    ilfname character varying(254),
    ilstitle character varying(254),
    ilsdata character varying(254),
    ilutitle character varying(254),
    iludata character varying(254),
    ildtitle character varying(254),
    ilddata character varying(254),
    ilititle character varying(254),
    ilidata character varying(254),
    iltx double precision,
    ilty double precision,
    iltz double precision,
    ilrx double precision,
    ilry double precision,
    ilrz double precision,
    ilsx double precision,
    ilsy double precision,
    ilsz double precision,
    illon double precision,
    illat double precision,
    ilhig double precision,
    ilzone character varying(254),
    ilofsx bigint,
    ilofsy bigint,
    ilvld bigint,
    ilorgid bigint,
    ilorglyr character varying(254),
    iltrsp bigint,
    illength double precision,
    ilarea double precision,
    ilmovie character varying(254),
    ilframeno bigint,
    ilfmpath character varying(254),
    ilfmname character varying(254),
    ilmframe1 bigint,
    ilmprojt1 bigint,
    ilmsrx1 bigint,
    ilmsry1 bigint,
    ilmframe2 bigint,
    ilmprojt2 bigint,
    ilmsrx2 bigint,
    ilmsry2 bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    nam_tmn character varying(100),
    batch character varying(50)
);


--
-- Name: pt_mula_jrb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_mula_jrb_shp (
    id integer,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    no_jln character varying(100),
    nam_jln character varying(100),
    jns_jln character varying(100),
    bil_lrg character varying(100),
    phk_kuasa character varying(100),
    latitude double precision,
    longitude double precision,
    gambar_1 character varying(100),
    gambar_2 character varying(100),
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    remarks character varying(100)
);


--
-- Name: pt_mula_plb_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_mula_plb_shp (
    id integer,
    geom public.geometry(Point,4326),
    obj_id character varying(100),
    nam_kwsn character varying(100),
    thn_daftar character varying(100),
    phk_kuasa character varying(100),
    pgsa_tpt character varying(100),
    jkpm character varying(100),
    latitude double precision,
    longitude double precision,
    gambar_1 character varying(100),
    gambar_2 character varying(100),
    kod_taman character varying(50),
    kod_daerah character varying(100),
    kod_mukim character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    remarks character varying(100)
);


--
-- Name: pt_nm_jln_lat_long; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_nm_jln_lat_long (
);


--
-- Name: pt_nm_jln_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_nm_jln_shp (
    id integer,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    nam_jln character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    pic character varying(50),
    ilid bigint,
    ilprimtype bigint,
    ilregd double precision,
    illasd double precision,
    ilgrp character varying(254),
    ilctitle character varying(254),
    ilss character varying(254),
    iltregd double precision,
    iltlasd double precision,
    iltype double precision,
    ilfpath character varying(254),
    ilfname character varying(254),
    ilstitle character varying(254),
    ilsdata character varying(254),
    ilutitle character varying(254),
    iludata character varying(254),
    ildtitle character varying(254),
    ilddata character varying(254),
    ilititle character varying(254),
    ilidata character varying(254),
    iltx double precision,
    ilty double precision,
    iltz double precision,
    ilrx double precision,
    ilry double precision,
    ilrz double precision,
    ilsx double precision,
    ilsy double precision,
    ilsz double precision,
    illon double precision,
    illat double precision,
    ilhig double precision,
    ilzone character varying(254),
    ilofsx bigint,
    ilofsy bigint,
    ilvld bigint,
    ilorgid bigint,
    ilorglyr character varying(254),
    iltrsp bigint,
    illength double precision,
    ilarea double precision,
    ilmovie character varying(254),
    ilframeno bigint,
    ilfmpath character varying(254),
    ilfmname character varying(254),
    ilmframe1 bigint,
    ilmprojt1 bigint,
    ilmsrx1 bigint,
    ilmsry1 bigint,
    ilmframe2 bigint,
    ilmprojt2 bigint,
    ilmsrx2 bigint,
    ilmsry2 bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    nam_tmn character varying(100),
    batch character varying(50)
);


--
-- Name: pt_nm_tmn_lat_long; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_nm_tmn_lat_long (
);


--
-- Name: pt_nm_tmn_shp; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.pt_nm_tmn_shp (
    id integer,
    geom public.geometry(PointZM,4326),
    obj_id character varying(100),
    nam_tmn character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    lat double precision,
    long double precision,
    pic character varying(50),
    ilid bigint,
    ilprimtype bigint,
    ilregd double precision,
    illasd double precision,
    ilgrp character varying(254),
    ilctitle character varying(254),
    ilss character varying(254),
    iltregd double precision,
    iltlasd double precision,
    iltype double precision,
    ilfpath character varying(254),
    ilfname character varying(254),
    ilstitle character varying(254),
    ilsdata character varying(254),
    ilutitle character varying(254),
    iludata character varying(254),
    ildtitle character varying(254),
    ilddata character varying(254),
    ilititle character varying(254),
    ilidata character varying(254),
    iltx double precision,
    ilty double precision,
    iltz double precision,
    ilrx double precision,
    ilry double precision,
    ilrz double precision,
    ilsx double precision,
    ilsy double precision,
    ilsz double precision,
    illon double precision,
    illat double precision,
    ilhig double precision,
    ilzone character varying(254),
    ilofsx bigint,
    ilofsy bigint,
    ilvld bigint,
    ilorgid bigint,
    ilorglyr character varying(254),
    iltrsp bigint,
    illength double precision,
    ilarea double precision,
    ilmovie character varying(254),
    ilframeno bigint,
    ilfmpath character varying(254),
    ilfmname character varying(254),
    ilmframe1 bigint,
    ilmprojt1 bigint,
    ilmsrx1 bigint,
    ilmsry1 bigint,
    ilmframe2 bigint,
    ilmprojt2 bigint,
    ilmsrx2 bigint,
    ilmsry2 bigint,
    kod_taman character varying(50),
    kod_mukim character varying(50),
    kod_daerah character varying(50),
    kod_negeri character varying(50),
    crtd_by character varying(50),
    crtd_date character varying(50),
    updt_by character varying(50),
    updt_date character varying(50),
    batch character varying(50)
);


--
-- Name: total_jln_marris; Type: TABLE; Schema: marris; Owner: -
--

CREATE TABLE marris.total_jln_marris (
);


--
-- Name: Daerah_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Daerah_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,4326),
    negeri character varying(30),
    kod_negeri character varying(2),
    daerah character varying(30),
    kod_daerah character varying(2),
    perimeter numeric,
    luas_dae character varying(30),
    luas_km2 double precision,
    luas_ha double precision,
    luas_ac double precision,
    obj_id character varying(10)
);


--
-- Name: Daerah_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Daerah_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Daerah_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Daerah_MDBG_id_seq" OWNED BY public."Daerah_MDBG".id;


--
-- Name: gunatanah_semasa_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gunatanah_semasa_shp (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,3384),
    "UPI" character varying(16),
    gtn1 character varying(50),
    gtn2 character varying(50),
    gtn3 character varying(150),
    nama character varying(150),
    kemaskini date,
    luas_h double precision,
    fcode character varying(6),
    kod_gtn character varying(7),
    negeri_id character varying(2),
    daerah_id character varying(4),
    mukim_id character varying(6),
    seksyen_id character varying(9),
    no_lot character varying(10),
    pbt_id character varying(6),
    tahun_data integer,
    semasa character varying(80),
    jum_ha double precision,
    jum_km2 double precision,
    jum_ac double precision,
    jumgs_ha double precision
);


--
-- Name: Gunatanah_Semasa_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Gunatanah_Semasa_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Gunatanah_Semasa_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Gunatanah_Semasa_id_seq" OWNED BY public.gunatanah_semasa_shp.id;


--
-- Name: Jalan_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Jalan_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,3384),
    "N_JLN" character varying(100),
    "J_ID" character varying(10),
    "J_KOD" character varying(10),
    "J_KAT" character varying(100),
    "KAT_SUBJLN" character varying(50),
    "J_JENIS" character varying(50),
    "J_LEBAR_ME" numeric,
    "J_PJG_KM" numeric,
    "BIL_LRG" bigint
);


--
-- Name: Jalan_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Jalan_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Jalan_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Jalan_MDBG_id_seq" OWNED BY public."Jalan_MDBG".id;


--
-- Name: Jln_marris_JRB; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Jln_marris_JRB" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,4326),
    "OBJ_ID" character varying(100),
    "NO_JLN" character varying(50),
    "NAM_JLN" character varying(254),
    "NAM_TMN" character varying(254),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "LBR_JLN" double precision,
    "PJG_JLN" double precision,
    "LBR_BH_KI" double precision,
    "JNS_BH_KI" character varying(100),
    "LBR_LKG_KI" double precision,
    "JNS_LKG_KI" character varying(100),
    "BTK_LKG_KI" character varying(100),
    "LBR_BH_KA" double precision,
    "JNS_BH_KA" character varying(100),
    "LBR_LKG_KA" double precision,
    "JNS_LKG_KA" character varying(100),
    "BTK_LKG_KA" character varying(100),
    "LAT_MULA" double precision,
    "LONG_MULA" double precision,
    "LAT_AKHIR" double precision,
    "LONG_AKHIR" double precision
);


--
-- Name: Jln_marris_JRB_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Jln_marris_JRB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Jln_marris_JRB_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Jln_marris_JRB_id_seq" OWNED BY public."Jln_marris_JRB".id;


--
-- Name: Jln_marris_PLB; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Jln_marris_PLB" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,4326),
    "OBJ_ID" character varying(100),
    "NAM_TMN" character varying(254),
    "POSKOD" character varying(100),
    "DAERAH" character varying(100),
    "NEGERI" character varying(100),
    "JNS_JLN" character varying(100),
    "BIL_LRG" character varying(100),
    "PHK_KUASA" character varying(100),
    "THN_DAF" character varying(100),
    "LBR_JLN" double precision,
    "PJG_JLN" double precision,
    "LBR_BH_KI" double precision,
    "JNS_BH_KI" character varying(100),
    "LBR_LKG_KI" double precision,
    "JNS_LKG_KI" character varying(100),
    "BTK_LKG_KI" character varying(100),
    "LBR_BH_KA" double precision,
    "JNS_BH_KA" character varying(100),
    "LBR_LKG_KA" double precision,
    "JNS_LKG_KA" character varying(100),
    "BTK_LKG_KA" character varying(100),
    "LAT_MULA" double precision,
    "LONG_MULA" double precision,
    "LAT_AKHIR" double precision,
    "LONG_AKHIR" double precision
);


--
-- Name: Jln_marris_PLB_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Jln_marris_PLB_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Jln_marris_PLB_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Jln_marris_PLB_id_seq" OWNED BY public."Jln_marris_PLB".id;


--
-- Name: LOT_NDCDB_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."LOT_NDCDB_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiPolygonZ,3384),
    "OBJECTID" bigint,
    "NEGERI" character varying(2),
    "DAERAH" character varying(2),
    "MUKIM" character varying(2),
    "SEKSYEN" character varying(3),
    "LOT" character varying(7),
    "UPI" character varying(16),
    "KELUASAN" double precision,
    "KOD_KEGUNA" character varying(2),
    "PA" character varying(25),
    "STATUS" double precision,
    "NOFAILUKUR" character varying(30),
    "NAMAPEMILI" character varying(100),
    "ALAMATPEMI" character varying(254),
    "GUID" character varying(32),
    "TARIKH_KEM" date,
    "MI_PRINX" double precision,
    "FASA" integer,
    "BLOCK" character varying(20),
    "CLASS" character varying(20),
    "KOD_TUJUAN" character varying(2),
    "KELUASAN_P" double precision,
    "KOD_UNITLU" character varying(1),
    "REMARK" character varying(254),
    "Shape_Leng" double precision,
    "Shape_Area" double precision
);


--
-- Name: LOT_NDCDB_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."LOT_NDCDB_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: LOT_NDCDB_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."LOT_NDCDB_MDBG_id_seq" OWNED BY public."LOT_NDCDB_MDBG".id;


--
-- Name: Mukim_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Mukim_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,4326),
    mukim character varying(50),
    kod_muk character varying(2),
    kod_dae character varying(3),
    kod_neg character varying(2),
    luas_km2 double precision,
    luas_ha double precision,
    luas_ac double precision,
    obj_id character varying(10)
);


--
-- Name: Mukim_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Mukim_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Mukim_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Mukim_MDBG_id_seq" OWNED BY public."Mukim_MDBG".id;


--
-- Name: Sungai_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Sungai_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiLineString,3384),
    "OBJECTID" integer,
    "DXF_LAYER" character varying(31),
    "ID_CODE" integer,
    "NAME" character varying(50),
    "SOURCE" character varying(30),
    "BASINCODIN" integer,
    "RIVERID" character varying(20),
    "DISTRICTID" character varying(20),
    "CATEGORY" character varying(30),
    "LENGTH" double precision,
    "FCODE" character varying(8),
    "TRIBUTARY" integer,
    "ZST" character varying(3),
    "ZND" character varying(3),
    "ZRD" character varying(3),
    "ZTH" character varying(3),
    "ZTH_1" character varying(3),
    "ZTH_12" character varying(3),
    "ZTH_123" character varying(3),
    "ZTH_1234" character varying(3),
    "ZTH_12345" character varying(3),
    "M_RIVER" character varying(3),
    "STATE" character varying(40),
    "DISTRICT" character varying(30),
    "STATE_CODE" character varying(2),
    "DISTR_CODE" character varying(3),
    "FCODE_1" character varying(8),
    "SHAPE_Leng" double precision,
    "BEARING" character varying(6),
    "River_Name" character varying(15),
    "GM_LAYER" character varying(25),
    "LAYER" character varying(25),
    "GM_TYPE" character varying(25),
    "ELEVATION" double precision,
    "Name_River" character varying(16),
    "M_Trunk" integer,
    "Shape_Le_1" double precision,
    "Shape_Le_2" double precision,
    "ID" double precision,
    "New_2012" integer,
    "Shape_Le_3" double precision
);


--
-- Name: Sungai_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Sungai_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Sungai_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Sungai_MDBG_id_seq" OWNED BY public."Sungai_MDBG".id;


--
-- Name: Taman_MDBG; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public."Taman_MDBG" (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,4326),
    "NAMA_TMN" character varying(80),
    "NO_FAIL" character varying(80),
    "LUAS_KM2" double precision,
    "LUAS_HA" double precision,
    "LUAS_AC" double precision,
    "LAT_Y" double precision,
    "LONG_X" double precision,
    "OBJ_ID" character varying(10)
);


--
-- Name: Taman_MDBG_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public."Taman_MDBG_id_seq"
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: Taman_MDBG_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public."Taman_MDBG_id_seq" OWNED BY public."Taman_MDBG".id;


--
-- Name: authorities; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.authorities (
    authority_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    person character varying(255) NOT NULL,
    mobile_no character varying(255) NOT NULL,
    contact_no character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    address character varying(255) NOT NULL,
    city character varying(255) NOT NULL,
    postcode character varying(255) NOT NULL,
    state_id bigint NOT NULL,
    timeout timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    coordinate_long character varying(255) NOT NULL,
    coordinate_lat character varying(255) NOT NULL,
    zoom_lvl integer NOT NULL,
    logo character varying(255) NOT NULL,
    geoserver_premise character varying(255) NOT NULL,
    geoserver_jln character varying(255) NOT NULL,
    geoserver_longkang character varying(255) NOT NULL,
    geoserver_hijau character varying(255) NOT NULL,
    geoserver_taman character varying(255) NOT NULL,
    spatial_name character varying(255) NOT NULL
);


--
-- Name: authorities_authority_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.authorities_authority_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: authorities_authority_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.authorities_authority_id_seq OWNED BY public.authorities.authority_id;


--
-- Name: departments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.departments (
    department_id bigint NOT NULL,
    department_name character varying(255) NOT NULL,
    active boolean NOT NULL
);


--
-- Name: departments_department_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.departments_department_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: departments_department_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.departments_department_id_seq OWNED BY public.departments.department_id;


--
-- Name: facilities; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.facilities (
    id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: facilities_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.facilities_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: facilities_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.facilities_id_seq OWNED BY public.facilities.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: gunatanah_zoning_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gunatanah_zoning_shp (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,3384),
    "UPI" character varying(16),
    gtn1 character varying(50),
    gtn2 character varying(50),
    gtn3 character varying(150),
    kod_gtn character varying(7),
    status character varying(50),
    nama character varying(150),
    no_lot character varying(10),
    luas_h double precision,
    fcode character varying(6),
    negeri_id character varying(2),
    daerah_id character varying(4),
    mukim_id character varying(6),
    seksyen_id character varying(9),
    pbt_id character varying(6),
    parlim_id character varying(5),
    dun_id character varying(5),
    nama_rt character varying(254),
    trkh_warta date,
    nama_bp character varying(254),
    bp_id character varying(6),
    "nama bpk" character varying(254),
    bpk_id character varying(10),
    densiti integer,
    nisb_plot integer,
    kaw_plinth integer,
    had_tinggi integer,
    kwln_khas character varying(254),
    kemaskini date,
    tahun_data integer,
    zoning character varying(80),
    jum_ha double precision,
    jum_km2 double precision,
    jum_ac double precision,
    jumkz_ha double precision
);


--
-- Name: gunatanah_zoning_shp_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.gunatanah_zoning_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: gunatanah_zoning_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.gunatanah_zoning_shp_id_seq OWNED BY public.gunatanah_zoning_shp.id;


--
-- Name: kaw_oper_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kaw_oper_shp (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,3384),
    "NOFAILUKUR" character varying(30),
    "NOPW" character varying(15),
    "KOD_JENIS_" character varying(10),
    "KETERANGAN" character varying(50),
    "KETERANG_1" character varying(100),
    "PERUNDANGA" character varying(10),
    "PERUNDAN_1" character varying(100),
    "KATEGORI_W" character varying(10),
    "TUJUAN_WAR" character varying(200),
    "NOWARTA" character varying(20),
    "NAMA_WARTA" character varying(100),
    "KOD_WARTA" character varying(15),
    "TARIKH_WAR" date,
    "NODW" character varying(15),
    "NOHW" character varying(15),
    "REVOCATION" character varying(15),
    "NOSKALA" bigint,
    "NAMA_AGENS" character varying(100),
    "NAMA_PEMOH" character varying(100),
    "RUJ_FAIL_P" character varying(100),
    "TARIKH_KEM" date,
    "MI_PRINX" bigint,
    "NOPU" character varying(25),
    "CATATAN" character varying(254)
);


--
-- Name: kaw_oper_shp_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.kaw_oper_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: kaw_oper_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.kaw_oper_shp_id_seq OWNED BY public.kaw_oper_shp.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: mukim_mdbg_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mukim_mdbg_shp (
    id integer,
    geom public.geometry(MultiPolygon,4326),
    mukim character varying(50),
    kod_muk character varying(2),
    kod_dae character varying(3),
    kod_neg character varying(2),
    luas_km2 double precision,
    luas_ha double precision,
    luas_ac double precision,
    obj_id character varying(10)
);


--
-- Name: oauth_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_access_tokens (
    id character varying(100) NOT NULL,
    user_id bigint,
    client_id bigint NOT NULL,
    name character varying(255),
    scopes text,
    revoked boolean NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone
);


--
-- Name: oauth_auth_codes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_auth_codes (
    id character varying(100) NOT NULL,
    user_id bigint NOT NULL,
    client_id bigint NOT NULL,
    scopes text,
    revoked boolean NOT NULL,
    expires_at timestamp(0) without time zone
);


--
-- Name: oauth_clients; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_clients (
    id bigint NOT NULL,
    user_id bigint,
    name character varying(255) NOT NULL,
    secret character varying(100),
    provider character varying(255),
    redirect text NOT NULL,
    personal_access_client boolean NOT NULL,
    password_client boolean NOT NULL,
    revoked boolean NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: oauth_clients_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.oauth_clients_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: oauth_clients_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.oauth_clients_id_seq OWNED BY public.oauth_clients.id;


--
-- Name: oauth_personal_access_clients; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_personal_access_clients (
    id bigint NOT NULL,
    client_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: oauth_personal_access_clients_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.oauth_personal_access_clients_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: oauth_personal_access_clients_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.oauth_personal_access_clients_id_seq OWNED BY public.oauth_personal_access_clients.id;


--
-- Name: oauth_refresh_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_refresh_tokens (
    id character varying(100) NOT NULL,
    access_token_id character varying(100) NOT NULL,
    revoked boolean NOT NULL,
    expires_at timestamp(0) without time zone
);


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_resets (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: penambahan_lampu; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.penambahan_lampu (
    id integer,
    geom public.geometry(PointZM,4326),
    "OBJ_ID" character varying(100),
    jns_lampu character varying(100),
    "BIL_LAMPU" character varying(100),
    nama_jalan character varying(100),
    poskod character varying(100),
    daerah character varying(100),
    negeri character varying(100),
    gambar_1 character varying(254),
    gambar_2 character varying(254),
    latitude double precision,
    longitude double precision,
    "PIC" character varying(50),
    "ILID" bigint,
    "ILPRIMTYPE" bigint,
    "ILREGD" double precision,
    "ILLASD" double precision,
    "ILGRP" character varying(254),
    "ILCTITLE" character varying(254),
    "ILSS" character varying(254),
    "ILTREGD" double precision,
    "ILTLASD" double precision,
    "ILTYPE" double precision,
    "ILFPATH" character varying(254),
    "ILFNAME" character varying(254),
    "ILSTITLE" character varying(254),
    "ILSDATA" character varying(254),
    "ILUTITLE" character varying(254),
    "ILUDATA" character varying(254),
    "ILDTITLE" character varying(254),
    "ILDDATA" character varying(254),
    "ILITITLE" character varying(254),
    "ILIDATA" character varying(254),
    "ILTX" double precision,
    "ILTY" double precision,
    "ILTZ" double precision,
    "ILRX" double precision,
    "ILRY" double precision,
    "ILRZ" double precision,
    "ILSX" double precision,
    "ILSY" double precision,
    "ILSZ" double precision,
    "ILLON" double precision,
    "ILLAT" double precision,
    "ILHIG" double precision,
    "ILZONE" character varying(254),
    "ILOFSX" bigint,
    "ILOFSY" bigint,
    "ILVLD" bigint,
    "ILORGID" bigint,
    "ILORGLYR" character varying(254),
    "ILTRSP" bigint,
    "ILLENGTH" double precision,
    "ILAREA" double precision,
    "ILMOVIE" character varying(254),
    "ILFRAMENO" bigint,
    "ILFMPATH" character varying(254),
    "ILFMNAME" character varying(254),
    "ILMFRAME1" bigint,
    "ILMPROJT1" bigint,
    "ILMSRX1" bigint,
    "ILMSRY1" bigint,
    "ILMFRAME2" bigint,
    "ILMPROJT2" bigint,
    "ILMSRX2" bigint,
    "ILMSRY2" bigint,
    "KOD_TAMAN" character varying(50),
    "KOD_MUKIM" character varying(50),
    "KOD_DAERAH" character varying(50),
    "KOD_NEGERI" character varying(50),
    "CRTD_BY" character varying(50),
    "CRTD_DATE" character varying(50),
    "UPDT_BY" character varying(50),
    "UPDT_DATE" character varying(50),
    "NAM_TMN" character varying(100),
    "BATCH" character varying(50)
);


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: states; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.states (
    state_id bigint NOT NULL,
    state_name character varying(255) NOT NULL
);


--
-- Name: states_state_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.states_state_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: states_state_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.states_state_id_seq OWNED BY public.states.state_id;


--
-- Name: taman_mdbg_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.taman_mdbg_shp (
    id integer,
    geom public.geometry(MultiPolygon,4326),
    nama_tmn character varying(80),
    no_fail character varying(80),
    luas_km2 double precision,
    luas_ha double precision,
    luas_ac double precision,
    lat_y double precision,
    long_x double precision,
    obj_id character varying(10),
    kod_tmn character varying(80)
);


--
-- Name: tanah_lapang_shp; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tanah_lapang_shp (
    id integer NOT NULL,
    geom public.geometry(MultiPolygon,3384),
    "AKTIVITI" character varying(50),
    "AKTIVITI2" character varying(50),
    "NO_LOT" character varying(15),
    "MUKIM" character varying(50),
    "DAERAH" character varying(50),
    "LuasHek" double precision,
    "LuasM²" character varying(50),
    "STWARTA" character varying(100),
    "NWARTA" character varying(50),
    "TRKHW" date,
    "T_Prmhn" date,
    "No_Fail" character varying(50),
    "N_LOKASI" character varying(100),
    "Ppn_Tnda" character varying(50),
    "Catatan" character varying(250),
    "No_Ruj_PDT" character varying(50),
    "Status_Ter" character varying(50),
    "Kategori" character varying(30),
    "Tahun" character varying(10),
    "No_Pelan" character varying(50)
);


--
-- Name: tanah_lapang_shp_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tanah_lapang_shp_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tanah_lapang_shp_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tanah_lapang_shp_id_seq OWNED BY public.tanah_lapang_shp.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: authority_user; Type: TABLE; Schema: staff; Owner: -
--

CREATE TABLE staff.authority_user (
    user_id bigint NOT NULL,
    category character varying(255) NOT NULL,
    username character varying(80) NOT NULL,
    first_name character varying(80) NOT NULL,
    last_name character varying(80) NOT NULL,
    password character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    mobile_phone character varying(11),
    contact_no character varying(20),
    last_update timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    last_login timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    module_id bigint NOT NULL,
    department_id bigint NOT NULL
);


--
-- Name: authority_user_user_id_seq; Type: SEQUENCE; Schema: staff; Owner: -
--

CREATE SEQUENCE staff.authority_user_user_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: authority_user_user_id_seq; Type: SEQUENCE OWNED BY; Schema: staff; Owner: -
--

ALTER SEQUENCE staff.authority_user_user_id_seq OWNED BY staff.authority_user.user_id;


--
-- Name: module; Type: TABLE; Schema: staff; Owner: -
--

CREATE TABLE staff.module (
    module_id bigint NOT NULL,
    license boolean NOT NULL,
    facility boolean NOT NULL,
    marris boolean NOT NULL,
    drone boolean NOT NULL,
    assessment boolean NOT NULL,
    eis boolean
);


--
-- Name: module_module_id_seq; Type: SEQUENCE; Schema: staff; Owner: -
--

CREATE SEQUENCE staff.module_module_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: module_module_id_seq; Type: SEQUENCE OWNED BY; Schema: staff; Owner: -
--

ALTER SEQUENCE staff.module_module_id_seq OWNED BY staff.module.module_id;


--
-- Name: collection_schedules; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.collection_schedules (
    schedule_id bigint NOT NULL,
    contractor_id bigint NOT NULL,
    tmn_id bigint NOT NULL,
    "Monday" boolean NOT NULL,
    "Tuesday" boolean NOT NULL,
    "Wednesday" boolean NOT NULL,
    "Thursday" boolean NOT NULL,
    "Friday" boolean NOT NULL,
    "Saturday" boolean NOT NULL,
    "Sunday" boolean NOT NULL,
    date date NOT NULL
);


--
-- Name: collection_schedules_schedule_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.collection_schedules_schedule_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: collection_schedules_schedule_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.collection_schedules_schedule_id_seq OWNED BY waste.collection_schedules.schedule_id;


--
-- Name: complaint_categories; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.complaint_categories (
    category_id bigint NOT NULL,
    name character(30) NOT NULL
);


--
-- Name: complaint_categories_category_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.complaint_categories_category_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: complaint_categories_category_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.complaint_categories_category_id_seq OWNED BY waste.complaint_categories.category_id;


--
-- Name: complaint_status; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.complaint_status (
    status_id bigint NOT NULL,
    category character(10) NOT NULL
);


--
-- Name: complaint_status_status_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.complaint_status_status_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: complaint_status_status_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.complaint_status_status_id_seq OWNED BY waste.complaint_status.status_id;


--
-- Name: complaints; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.complaints (
    complaints_id bigint NOT NULL,
    category_id bigint NOT NULL,
    picture character(100) NOT NULL,
    description character(200) NOT NULL,
    longitude double precision NOT NULL,
    latitude double precision NOT NULL,
    date date NOT NULL,
    "time" timestamp(0) without time zone NOT NULL,
    user_id bigint NOT NULL,
    status_id bigint NOT NULL,
    contractor_id bigint NOT NULL
);


--
-- Name: complaints_complaints_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.complaints_complaints_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: complaints_complaints_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.complaints_complaints_id_seq OWNED BY waste.complaints.complaints_id;


--
-- Name: contractor; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.contractor (
    contractor_id bigint NOT NULL,
    name character(100) NOT NULL,
    address text NOT NULL,
    email character(100) NOT NULL,
    tender_id character(10) NOT NULL,
    phone character(20),
    fax character(20),
    active boolean NOT NULL,
    year character(10) NOT NULL,
    password character(255) NOT NULL,
    "GCMID" character(100) NOT NULL,
    authority_id bigint NOT NULL,
    pic_id bigint NOT NULL,
    category_id bigint NOT NULL
);


--
-- Name: contractor_PIC; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste."contractor_PIC" (
    pic_id bigint NOT NULL,
    name character(250) NOT NULL
);


--
-- Name: contractor_PIC_pic_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste."contractor_PIC_pic_id_seq"
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: contractor_PIC_pic_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste."contractor_PIC_pic_id_seq" OWNED BY waste."contractor_PIC".pic_id;


--
-- Name: contractor_categories; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.contractor_categories (
    category_id bigint NOT NULL,
    type character varying(255) NOT NULL,
    description character(200) NOT NULL
);


--
-- Name: contractor_categories_category_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.contractor_categories_category_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: contractor_categories_category_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.contractor_categories_category_id_seq OWNED BY waste.contractor_categories.category_id;


--
-- Name: contractor_contractor_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.contractor_contractor_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: contractor_contractor_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.contractor_contractor_id_seq OWNED BY waste.contractor.contractor_id;


--
-- Name: notification; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.notification (
    notification_id bigint NOT NULL,
    title character(100) NOT NULL,
    message character(200) NOT NULL,
    contractor_id bigint NOT NULL,
    authority_id bigint NOT NULL,
    read boolean
);


--
-- Name: notification_notification_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.notification_notification_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: notification_notification_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.notification_notification_id_seq OWNED BY waste.notification.notification_id;


--
-- Name: sensors; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.sensors (
    sensor_id bigint NOT NULL,
    model character varying(50) NOT NULL,
    latitude double precision NOT NULL,
    longitude double precision NOT NULL,
    area_id integer NOT NULL,
    board character varying(50) NOT NULL,
    picture character varying(100) NOT NULL,
    install_date date NOT NULL,
    imei character varying(50) NOT NULL,
    sensor_active boolean NOT NULL,
    authority_id bigint NOT NULL,
    install_area character varying(100) NOT NULL
);


--
-- Name: sensors_sensor_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.sensors_sensor_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: sensors_sensor_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.sensors_sensor_id_seq OWNED BY waste.sensors.sensor_id;


--
-- Name: signals; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.signals (
    signal_id bigint NOT NULL,
    sequance_no integer NOT NULL,
    lantitude double precision NOT NULL,
    longitude double precision NOT NULL,
    x double precision NOT NULL,
    y double precision NOT NULL,
    z double precision NOT NULL,
    batstat character varying(30) NOT NULL,
    ultrasound_1 character(10) NOT NULL,
    flag integer NOT NULL,
    ultrasound_2 character(10),
    imei character(30) NOT NULL,
    ultrasound_3 character(10),
    ultrasound_4 character(10),
    srv_date date NOT NULL,
    srv_time timestamp(0) without time zone NOT NULL
);


--
-- Name: signals_signal_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.signals_signal_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: signals_signal_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.signals_signal_id_seq OWNED BY waste.signals.signal_id;


--
-- Name: taman; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.taman (
    tmn_id bigint NOT NULL,
    name character varying(300) NOT NULL
);


--
-- Name: taman_tmn_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.taman_tmn_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: taman_tmn_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.taman_tmn_id_seq OWNED BY waste.taman.tmn_id;


--
-- Name: task_sources; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.task_sources (
    source_id bigint NOT NULL,
    name character(50) NOT NULL,
    icon character(200)
);


--
-- Name: task_sources_source_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.task_sources_source_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: task_sources_source_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.task_sources_source_id_seq OWNED BY waste.task_sources.source_id;


--
-- Name: task_status; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.task_status (
    status_id bigint NOT NULL,
    name character(100) NOT NULL,
    icon character(200)
);


--
-- Name: task_status_status_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.task_status_status_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: task_status_status_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.task_status_status_id_seq OWNED BY waste.task_status.status_id;


--
-- Name: tasks; Type: TABLE; Schema: waste; Owner: -
--

CREATE TABLE waste.tasks (
    task_id bigint NOT NULL,
    source_id bigint NOT NULL,
    contractor_id bigint NOT NULL,
    date date NOT NULL,
    status_id bigint NOT NULL,
    sensor_id bigint NOT NULL,
    "time" timestamp(0) without time zone NOT NULL,
    title character(50) NOT NULL,
    description character varying(300) NOT NULL,
    longitude double precision NOT NULL,
    latitude double precision NOT NULL,
    completed_date date NOT NULL,
    completed_time timestamp(0) without time zone NOT NULL,
    completed boolean NOT NULL,
    picture_after character(100) NOT NULL,
    updated_description character varying(300) NOT NULL,
    picture_before character(100) NOT NULL,
    authority_id bigint NOT NULL,
    area character varying(300) NOT NULL,
    updated_longitude double precision NOT NULL,
    updated_latitude double precision NOT NULL
);


--
-- Name: tasks_task_id_seq; Type: SEQUENCE; Schema: waste; Owner: -
--

CREATE SEQUENCE waste.tasks_task_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tasks_task_id_seq; Type: SEQUENCE OWNED BY; Schema: waste; Owner: -
--

ALTER SEQUENCE waste.tasks_task_id_seq OWNED BY waste.tasks.task_id;


--
-- Name: admin_user user_id; Type: DEFAULT; Schema: administrator; Owner: -
--

ALTER TABLE ONLY administrator.admin_user ALTER COLUMN user_id SET DEFAULT nextval('administrator.admin_user_user_id_seq'::regclass);


--
-- Name: audit_trails audit_id; Type: DEFAULT; Schema: administrator; Owner: -
--

ALTER TABLE ONLY administrator.audit_trails ALTER COLUMN audit_id SET DEFAULT nextval('administrator.audit_trails_audit_id_seq'::regclass);


--
-- Name: penilaian_shp id; Type: DEFAULT; Schema: assessment; Owner: -
--

ALTER TABLE ONLY assessment.penilaian_shp ALTER COLUMN id SET DEFAULT nextval('assessment."Penilaian_id_seq"'::regclass);


--
-- Name: drone_file_forms drone_id; Type: DEFAULT; Schema: drone; Owner: -
--

ALTER TABLE ONLY drone.drone_file_forms ALTER COLUMN drone_id SET DEFAULT nextval('drone.drone_file_forms_drone_id_seq'::regclass);


--
-- Name: Mukim_MDBG id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility."Mukim_MDBG" ALTER COLUMN id SET DEFAULT nextval('facility."Mukim_MDBG_id_seq"'::regclass);


--
-- Name: booking_sessions session_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.booking_sessions ALTER COLUMN session_id SET DEFAULT nextval('facility.booking_sessions_session_id_seq'::regclass);


--
-- Name: bookings book_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.bookings ALTER COLUMN book_id SET DEFAULT nextval('facility.bookings_book_id_seq'::regclass);


--
-- Name: enforcer enforcer_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer ALTER COLUMN enforcer_id SET DEFAULT nextval('facility.enforcer_enforcer_id_seq'::regclass);


--
-- Name: enforcer_pic pic_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer_pic ALTER COLUMN pic_id SET DEFAULT nextval('facility.enforcer_pic_pic_id_seq'::regclass);


--
-- Name: harta_shp id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.harta_shp ALTER COLUMN id SET DEFAULT nextval('facility.harta_shp_id_seq'::regclass);


--
-- Name: lampu_jalan_shp id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.lampu_jalan_shp ALTER COLUMN id SET DEFAULT nextval('facility.lampu_jalan_shp_id_seq'::regclass);


--
-- Name: letak_kenderaan_shp id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.letak_kenderaan_shp ALTER COLUMN id SET DEFAULT nextval('facility.letak_kenderaan_shp_id_seq'::regclass);


--
-- Name: location_types type_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.location_types ALTER COLUMN type_id SET DEFAULT nextval('facility.location_types_type_id_seq'::regclass);


--
-- Name: public_location location_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.public_location ALTER COLUMN location_id SET DEFAULT nextval('facility.public_location_location_id_seq'::regclass);


--
-- Name: tanah_lapang_shp id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.tanah_lapang_shp ALTER COLUMN id SET DEFAULT nextval('facility.tanah_lapang_shp_id_seq'::regclass);


--
-- Name: task_assigns assign_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.task_assigns ALTER COLUMN assign_id SET DEFAULT nextval('facility.task_assigns_assign_id_seq'::regclass);


--
-- Name: taskforce_categories type_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.taskforce_categories ALTER COLUMN type_id SET DEFAULT nextval('facility.taskforce_categories_type_id_seq'::regclass);


--
-- Name: update_task update_id; Type: DEFAULT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.update_task ALTER COLUMN update_id SET DEFAULT nextval('facility.update_task_update_id_seq'::regclass);


--
-- Name: pelesenan_shp id; Type: DEFAULT; Schema: lesen; Owner: -
--

ALTER TABLE ONLY lesen.pelesenan_shp ALTER COLUMN id SET DEFAULT nextval('lesen.pelesenan_id_seq'::regclass);


--
-- Name: penambahan_lesen lesen_id; Type: DEFAULT; Schema: lesen; Owner: -
--

ALTER TABLE ONLY lesen.penambahan_lesen ALTER COLUMN lesen_id SET DEFAULT nextval('lesen.penambahan_lesen_lesen_id_seq'::regclass);


--
-- Name: Jln_marris_JRB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Jln_marris_JRB" ALTER COLUMN id SET DEFAULT nextval('marris."Jln_marris_JRB_id_seq"'::regclass);


--
-- Name: Jln_marris_PLB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Jln_marris_PLB" ALTER COLUMN id SET DEFAULT nextval('marris."Jln_marris_PLB_id_seq"'::regclass);


--
-- Name: Pt_Akhir_JRB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Akhir_JRB" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Akhir_JRB_id_seq"'::regclass);


--
-- Name: Pt_Akhir_PLB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Akhir_PLB" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Akhir_PLB_id_seq"'::regclass);


--
-- Name: Pt_Amaran id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Amaran" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Amaran_id_seq"'::regclass);


--
-- Name: Pt_Arah id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Arah" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Arah_id_seq"'::regclass);


--
-- Name: Pt_Mula_JRB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Mula_JRB" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Mula_JRB_id_seq"'::regclass);


--
-- Name: Pt_Mula_PLB id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Mula_PLB" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Mula_PLB_id_seq"'::regclass);


--
-- Name: Pt_Nm_Jln id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Nm_Jln" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Nm_Jln_id_seq"'::regclass);


--
-- Name: Pt_Nm_Tmn id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Nm_Tmn" ALTER COLUMN id SET DEFAULT nextval('marris."Pt_Nm_Tmn_id_seq"'::regclass);


--
-- Name: bonggol id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris.bonggol ALTER COLUMN id SET DEFAULT nextval('marris.bonggol_id_seq'::regclass);


--
-- Name: lampu_jalan id; Type: DEFAULT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris.lampu_jalan ALTER COLUMN id SET DEFAULT nextval('marris.lampu_jalan_id_seq'::regclass);


--
-- Name: Daerah_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Daerah_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."Daerah_MDBG_id_seq"'::regclass);


--
-- Name: Jalan_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jalan_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."Jalan_MDBG_id_seq"'::regclass);


--
-- Name: Jln_marris_JRB id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jln_marris_JRB" ALTER COLUMN id SET DEFAULT nextval('public."Jln_marris_JRB_id_seq"'::regclass);


--
-- Name: Jln_marris_PLB id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jln_marris_PLB" ALTER COLUMN id SET DEFAULT nextval('public."Jln_marris_PLB_id_seq"'::regclass);


--
-- Name: LOT_NDCDB_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."LOT_NDCDB_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."LOT_NDCDB_MDBG_id_seq"'::regclass);


--
-- Name: Mukim_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Mukim_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."Mukim_MDBG_id_seq"'::regclass);


--
-- Name: Sungai_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Sungai_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."Sungai_MDBG_id_seq"'::regclass);


--
-- Name: Taman_MDBG id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Taman_MDBG" ALTER COLUMN id SET DEFAULT nextval('public."Taman_MDBG_id_seq"'::regclass);


--
-- Name: authorities authority_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.authorities ALTER COLUMN authority_id SET DEFAULT nextval('public.authorities_authority_id_seq'::regclass);


--
-- Name: departments department_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.departments ALTER COLUMN department_id SET DEFAULT nextval('public.departments_department_id_seq'::regclass);


--
-- Name: facilities id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.facilities ALTER COLUMN id SET DEFAULT nextval('public.facilities_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: gunatanah_semasa_shp id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gunatanah_semasa_shp ALTER COLUMN id SET DEFAULT nextval('public."Gunatanah_Semasa_id_seq"'::regclass);


--
-- Name: gunatanah_zoning_shp id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gunatanah_zoning_shp ALTER COLUMN id SET DEFAULT nextval('public.gunatanah_zoning_shp_id_seq'::regclass);


--
-- Name: kaw_oper_shp id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kaw_oper_shp ALTER COLUMN id SET DEFAULT nextval('public.kaw_oper_shp_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: oauth_clients id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_clients ALTER COLUMN id SET DEFAULT nextval('public.oauth_clients_id_seq'::regclass);


--
-- Name: oauth_personal_access_clients id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_personal_access_clients ALTER COLUMN id SET DEFAULT nextval('public.oauth_personal_access_clients_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: states state_id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.states ALTER COLUMN state_id SET DEFAULT nextval('public.states_state_id_seq'::regclass);


--
-- Name: tanah_lapang_shp id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tanah_lapang_shp ALTER COLUMN id SET DEFAULT nextval('public.tanah_lapang_shp_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: authority_user user_id; Type: DEFAULT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.authority_user ALTER COLUMN user_id SET DEFAULT nextval('staff.authority_user_user_id_seq'::regclass);


--
-- Name: module module_id; Type: DEFAULT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.module ALTER COLUMN module_id SET DEFAULT nextval('staff.module_module_id_seq'::regclass);


--
-- Name: collection_schedules schedule_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.collection_schedules ALTER COLUMN schedule_id SET DEFAULT nextval('waste.collection_schedules_schedule_id_seq'::regclass);


--
-- Name: complaint_categories category_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaint_categories ALTER COLUMN category_id SET DEFAULT nextval('waste.complaint_categories_category_id_seq'::regclass);


--
-- Name: complaint_status status_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaint_status ALTER COLUMN status_id SET DEFAULT nextval('waste.complaint_status_status_id_seq'::regclass);


--
-- Name: complaints complaints_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints ALTER COLUMN complaints_id SET DEFAULT nextval('waste.complaints_complaints_id_seq'::regclass);


--
-- Name: contractor contractor_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor ALTER COLUMN contractor_id SET DEFAULT nextval('waste.contractor_contractor_id_seq'::regclass);


--
-- Name: contractor_PIC pic_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste."contractor_PIC" ALTER COLUMN pic_id SET DEFAULT nextval('waste."contractor_PIC_pic_id_seq"'::regclass);


--
-- Name: contractor_categories category_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor_categories ALTER COLUMN category_id SET DEFAULT nextval('waste.contractor_categories_category_id_seq'::regclass);


--
-- Name: notification notification_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.notification ALTER COLUMN notification_id SET DEFAULT nextval('waste.notification_notification_id_seq'::regclass);


--
-- Name: sensors sensor_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.sensors ALTER COLUMN sensor_id SET DEFAULT nextval('waste.sensors_sensor_id_seq'::regclass);


--
-- Name: signals signal_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.signals ALTER COLUMN signal_id SET DEFAULT nextval('waste.signals_signal_id_seq'::regclass);


--
-- Name: taman tmn_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.taman ALTER COLUMN tmn_id SET DEFAULT nextval('waste.taman_tmn_id_seq'::regclass);


--
-- Name: task_sources source_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.task_sources ALTER COLUMN source_id SET DEFAULT nextval('waste.task_sources_source_id_seq'::regclass);


--
-- Name: task_status status_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.task_status ALTER COLUMN status_id SET DEFAULT nextval('waste.task_status_status_id_seq'::regclass);


--
-- Name: tasks task_id; Type: DEFAULT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks ALTER COLUMN task_id SET DEFAULT nextval('waste.tasks_task_id_seq'::regclass);


--
-- Name: admin_user admin_user_pkey; Type: CONSTRAINT; Schema: administrator; Owner: -
--

ALTER TABLE ONLY administrator.admin_user
    ADD CONSTRAINT admin_user_pkey PRIMARY KEY (user_id);


--
-- Name: audit_trails audit_trails_pkey; Type: CONSTRAINT; Schema: administrator; Owner: -
--

ALTER TABLE ONLY administrator.audit_trails
    ADD CONSTRAINT audit_trails_pkey PRIMARY KEY (audit_id);


--
-- Name: penilaian_shp Penilaian_pkey; Type: CONSTRAINT; Schema: assessment; Owner: -
--

ALTER TABLE ONLY assessment.penilaian_shp
    ADD CONSTRAINT "Penilaian_pkey" PRIMARY KEY (id);


--
-- Name: drone_file_forms drone_file_forms_pkey; Type: CONSTRAINT; Schema: drone; Owner: -
--

ALTER TABLE ONLY drone.drone_file_forms
    ADD CONSTRAINT drone_file_forms_pkey PRIMARY KEY (drone_id);


--
-- Name: Mukim_MDBG Mukim_MDBG_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility."Mukim_MDBG"
    ADD CONSTRAINT "Mukim_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: booking_sessions booking_sessions_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.booking_sessions
    ADD CONSTRAINT booking_sessions_pkey PRIMARY KEY (session_id);


--
-- Name: bookings bookings_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.bookings
    ADD CONSTRAINT bookings_pkey PRIMARY KEY (book_id);


--
-- Name: enforcer_pic enforcer_pic_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer_pic
    ADD CONSTRAINT enforcer_pic_pkey PRIMARY KEY (pic_id);


--
-- Name: enforcer enforcer_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer
    ADD CONSTRAINT enforcer_pkey PRIMARY KEY (enforcer_id);


--
-- Name: harta_shp harta_shp_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.harta_shp
    ADD CONSTRAINT harta_shp_pkey PRIMARY KEY (id);


--
-- Name: lampu_jalan_shp lampu_jalan_shp_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.lampu_jalan_shp
    ADD CONSTRAINT lampu_jalan_shp_pkey PRIMARY KEY (id);


--
-- Name: letak_kenderaan_shp letak_kenderaan_shp_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.letak_kenderaan_shp
    ADD CONSTRAINT letak_kenderaan_shp_pkey PRIMARY KEY (id);


--
-- Name: location_types location_types_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.location_types
    ADD CONSTRAINT location_types_pkey PRIMARY KEY (type_id);


--
-- Name: public_location public_location_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.public_location
    ADD CONSTRAINT public_location_pkey PRIMARY KEY (location_id);


--
-- Name: tanah_lapang_shp tanah_lapang_shp_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.tanah_lapang_shp
    ADD CONSTRAINT tanah_lapang_shp_pkey PRIMARY KEY (id);


--
-- Name: task_assigns task_assigns_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.task_assigns
    ADD CONSTRAINT task_assigns_pkey PRIMARY KEY (assign_id);


--
-- Name: taskforce_categories taskforce_categories_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.taskforce_categories
    ADD CONSTRAINT taskforce_categories_pkey PRIMARY KEY (type_id);


--
-- Name: update_task update_task_pkey; Type: CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.update_task
    ADD CONSTRAINT update_task_pkey PRIMARY KEY (update_id);


--
-- Name: pelesenan_shp pelesenan_pkey; Type: CONSTRAINT; Schema: lesen; Owner: -
--

ALTER TABLE ONLY lesen.pelesenan_shp
    ADD CONSTRAINT pelesenan_pkey PRIMARY KEY (id);


--
-- Name: penambahan_lesen penambahan_lesen_pkey; Type: CONSTRAINT; Schema: lesen; Owner: -
--

ALTER TABLE ONLY lesen.penambahan_lesen
    ADD CONSTRAINT penambahan_lesen_pkey PRIMARY KEY (lesen_id);


--
-- Name: Jln_marris_JRB Jln_marris_JRB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Jln_marris_JRB"
    ADD CONSTRAINT "Jln_marris_JRB_pkey" PRIMARY KEY (id);


--
-- Name: Jln_marris_PLB Jln_marris_PLB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Jln_marris_PLB"
    ADD CONSTRAINT "Jln_marris_PLB_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Akhir_JRB Pt_Akhir_JRB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Akhir_JRB"
    ADD CONSTRAINT "Pt_Akhir_JRB_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Akhir_PLB Pt_Akhir_PLB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Akhir_PLB"
    ADD CONSTRAINT "Pt_Akhir_PLB_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Amaran Pt_Amaran_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Amaran"
    ADD CONSTRAINT "Pt_Amaran_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Arah Pt_Arah_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Arah"
    ADD CONSTRAINT "Pt_Arah_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Mula_JRB Pt_Mula_JRB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Mula_JRB"
    ADD CONSTRAINT "Pt_Mula_JRB_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Mula_PLB Pt_Mula_PLB_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Mula_PLB"
    ADD CONSTRAINT "Pt_Mula_PLB_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Nm_Jln Pt_Nm_Jln_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Nm_Jln"
    ADD CONSTRAINT "Pt_Nm_Jln_pkey" PRIMARY KEY (id);


--
-- Name: Pt_Nm_Tmn Pt_Nm_Tmn_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris."Pt_Nm_Tmn"
    ADD CONSTRAINT "Pt_Nm_Tmn_pkey" PRIMARY KEY (id);


--
-- Name: bonggol bonggol_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris.bonggol
    ADD CONSTRAINT bonggol_pkey PRIMARY KEY (id);


--
-- Name: lampu_jalan lampu_jalan_pkey; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris.lampu_jalan
    ADD CONSTRAINT lampu_jalan_pkey PRIMARY KEY (id);


--
-- Name: papan_tanda papan_tanda_pk; Type: CONSTRAINT; Schema: marris; Owner: -
--

ALTER TABLE ONLY marris.papan_tanda
    ADD CONSTRAINT papan_tanda_pk PRIMARY KEY (tanda_id);


--
-- Name: Daerah_MDBG Daerah_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Daerah_MDBG"
    ADD CONSTRAINT "Daerah_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: gunatanah_semasa_shp Gunatanah_Semasa_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gunatanah_semasa_shp
    ADD CONSTRAINT "Gunatanah_Semasa_pkey" PRIMARY KEY (id);


--
-- Name: Jalan_MDBG Jalan_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jalan_MDBG"
    ADD CONSTRAINT "Jalan_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: Jln_marris_JRB Jln_marris_JRB_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jln_marris_JRB"
    ADD CONSTRAINT "Jln_marris_JRB_pkey" PRIMARY KEY (id);


--
-- Name: Jln_marris_PLB Jln_marris_PLB_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Jln_marris_PLB"
    ADD CONSTRAINT "Jln_marris_PLB_pkey" PRIMARY KEY (id);


--
-- Name: LOT_NDCDB_MDBG LOT_NDCDB_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."LOT_NDCDB_MDBG"
    ADD CONSTRAINT "LOT_NDCDB_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: Mukim_MDBG Mukim_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Mukim_MDBG"
    ADD CONSTRAINT "Mukim_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: Sungai_MDBG Sungai_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Sungai_MDBG"
    ADD CONSTRAINT "Sungai_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: Taman_MDBG Taman_MDBG_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public."Taman_MDBG"
    ADD CONSTRAINT "Taman_MDBG_pkey" PRIMARY KEY (id);


--
-- Name: authorities authorities_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.authorities
    ADD CONSTRAINT authorities_pkey PRIMARY KEY (authority_id);


--
-- Name: departments departments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_pkey PRIMARY KEY (department_id);


--
-- Name: facilities facilities_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.facilities
    ADD CONSTRAINT facilities_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: gunatanah_zoning_shp gunatanah_zoning_shp_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gunatanah_zoning_shp
    ADD CONSTRAINT gunatanah_zoning_shp_pkey PRIMARY KEY (id);


--
-- Name: kaw_oper_shp kaw_oper_shp_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kaw_oper_shp
    ADD CONSTRAINT kaw_oper_shp_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: oauth_access_tokens oauth_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_access_tokens
    ADD CONSTRAINT oauth_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: oauth_auth_codes oauth_auth_codes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_auth_codes
    ADD CONSTRAINT oauth_auth_codes_pkey PRIMARY KEY (id);


--
-- Name: oauth_clients oauth_clients_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_clients
    ADD CONSTRAINT oauth_clients_pkey PRIMARY KEY (id);


--
-- Name: oauth_personal_access_clients oauth_personal_access_clients_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_personal_access_clients
    ADD CONSTRAINT oauth_personal_access_clients_pkey PRIMARY KEY (id);


--
-- Name: oauth_refresh_tokens oauth_refresh_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_refresh_tokens
    ADD CONSTRAINT oauth_refresh_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: failed_jobs public_failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT public_failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: users public_users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT public_users_email_unique UNIQUE (email);


--
-- Name: states states_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.states
    ADD CONSTRAINT states_pkey PRIMARY KEY (state_id);


--
-- Name: tanah_lapang_shp tanah_lapang_shp_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tanah_lapang_shp
    ADD CONSTRAINT tanah_lapang_shp_pkey PRIMARY KEY (id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: authority_user authority_user_pkey; Type: CONSTRAINT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.authority_user
    ADD CONSTRAINT authority_user_pkey PRIMARY KEY (user_id);


--
-- Name: module module_pkey; Type: CONSTRAINT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.module
    ADD CONSTRAINT module_pkey PRIMARY KEY (module_id);


--
-- Name: collection_schedules collection_schedules_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.collection_schedules
    ADD CONSTRAINT collection_schedules_pkey PRIMARY KEY (schedule_id);


--
-- Name: complaint_categories complaint_categories_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaint_categories
    ADD CONSTRAINT complaint_categories_pkey PRIMARY KEY (category_id);


--
-- Name: complaint_status complaint_status_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaint_status
    ADD CONSTRAINT complaint_status_pkey PRIMARY KEY (status_id);


--
-- Name: complaints complaints_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints
    ADD CONSTRAINT complaints_pkey PRIMARY KEY (complaints_id);


--
-- Name: contractor_PIC contractor_PIC_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste."contractor_PIC"
    ADD CONSTRAINT "contractor_PIC_pkey" PRIMARY KEY (pic_id);


--
-- Name: contractor_categories contractor_categories_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor_categories
    ADD CONSTRAINT contractor_categories_pkey PRIMARY KEY (category_id);


--
-- Name: contractor contractor_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor
    ADD CONSTRAINT contractor_pkey PRIMARY KEY (contractor_id);


--
-- Name: notification notification_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.notification
    ADD CONSTRAINT notification_pkey PRIMARY KEY (notification_id);


--
-- Name: sensors sensors_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.sensors
    ADD CONSTRAINT sensors_pkey PRIMARY KEY (sensor_id);


--
-- Name: signals signals_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.signals
    ADD CONSTRAINT signals_pkey PRIMARY KEY (signal_id);


--
-- Name: taman taman_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.taman
    ADD CONSTRAINT taman_pkey PRIMARY KEY (tmn_id);


--
-- Name: task_sources task_sources_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.task_sources
    ADD CONSTRAINT task_sources_pkey PRIMARY KEY (source_id);


--
-- Name: task_status task_status_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.task_status
    ADD CONSTRAINT task_status_pkey PRIMARY KEY (status_id);


--
-- Name: tasks tasks_pkey; Type: CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT tasks_pkey PRIMARY KEY (task_id);


--
-- Name: oauth_access_tokens_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_access_tokens_user_id_index ON public.oauth_access_tokens USING btree (user_id);


--
-- Name: oauth_auth_codes_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_auth_codes_user_id_index ON public.oauth_auth_codes USING btree (user_id);


--
-- Name: oauth_clients_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_clients_user_id_index ON public.oauth_clients USING btree (user_id);


--
-- Name: oauth_refresh_tokens_access_token_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_refresh_tokens_access_token_id_index ON public.oauth_refresh_tokens USING btree (access_token_id);


--
-- Name: password_resets_email_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX password_resets_email_index ON public.password_resets USING btree (email);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: admin_user administrator_admin_user_department_id_foreign; Type: FK CONSTRAINT; Schema: administrator; Owner: -
--

ALTER TABLE ONLY administrator.admin_user
    ADD CONSTRAINT administrator_admin_user_department_id_foreign FOREIGN KEY (department_id) REFERENCES public.departments(department_id);


--
-- Name: bookings facility_bookings_session_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.bookings
    ADD CONSTRAINT facility_bookings_session_id_foreign FOREIGN KEY (session_id) REFERENCES facility.booking_sessions(session_id);


--
-- Name: enforcer facility_enforcer_pic_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer
    ADD CONSTRAINT facility_enforcer_pic_id_foreign FOREIGN KEY (pic_id) REFERENCES facility.enforcer_pic(pic_id);


--
-- Name: enforcer facility_enforcer_type_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer
    ADD CONSTRAINT facility_enforcer_type_id_foreign FOREIGN KEY (type_id) REFERENCES facility.taskforce_categories(type_id);


--
-- Name: enforcer facility_enforcer_user_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.enforcer
    ADD CONSTRAINT facility_enforcer_user_id_foreign FOREIGN KEY (user_id) REFERENCES staff.authority_user(user_id);


--
-- Name: public_location facility_public_location_enforcer_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.public_location
    ADD CONSTRAINT facility_public_location_enforcer_id_foreign FOREIGN KEY (enforcer_id) REFERENCES facility.enforcer(enforcer_id);


--
-- Name: public_location facility_public_location_type_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.public_location
    ADD CONSTRAINT facility_public_location_type_id_foreign FOREIGN KEY (type_id) REFERENCES facility.location_types(type_id);


--
-- Name: public_location facility_public_location_user_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.public_location
    ADD CONSTRAINT facility_public_location_user_id_foreign FOREIGN KEY (user_id) REFERENCES staff.authority_user(user_id);


--
-- Name: task_assigns facility_task_assigns_enforcer_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.task_assigns
    ADD CONSTRAINT facility_task_assigns_enforcer_id_foreign FOREIGN KEY (enforcer_id) REFERENCES facility.enforcer(enforcer_id) ON DELETE CASCADE;


--
-- Name: task_assigns facility_task_assigns_location_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.task_assigns
    ADD CONSTRAINT facility_task_assigns_location_id_foreign FOREIGN KEY (location_id) REFERENCES facility.public_location(location_id) ON DELETE CASCADE;


--
-- Name: task_assigns facility_task_assigns_user_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.task_assigns
    ADD CONSTRAINT facility_task_assigns_user_id_foreign FOREIGN KEY (user_id) REFERENCES staff.authority_user(user_id) ON DELETE CASCADE;


--
-- Name: update_task facility_update_task_assign_id_foreign; Type: FK CONSTRAINT; Schema: facility; Owner: -
--

ALTER TABLE ONLY facility.update_task
    ADD CONSTRAINT facility_update_task_assign_id_foreign FOREIGN KEY (assign_id) REFERENCES facility.task_assigns(assign_id);


--
-- Name: authorities authorities_state_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.authorities
    ADD CONSTRAINT authorities_state_id_foreign FOREIGN KEY (state_id) REFERENCES public.states(state_id);


--
-- Name: authority_user staff_authority_user_department_id_foreign; Type: FK CONSTRAINT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.authority_user
    ADD CONSTRAINT staff_authority_user_department_id_foreign FOREIGN KEY (department_id) REFERENCES public.departments(department_id);


--
-- Name: authority_user staff_authority_user_module_id_foreign; Type: FK CONSTRAINT; Schema: staff; Owner: -
--

ALTER TABLE ONLY staff.authority_user
    ADD CONSTRAINT staff_authority_user_module_id_foreign FOREIGN KEY (module_id) REFERENCES staff.module(module_id);


--
-- Name: collection_schedules waste_collection_schedules_contractor_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.collection_schedules
    ADD CONSTRAINT waste_collection_schedules_contractor_id_foreign FOREIGN KEY (contractor_id) REFERENCES waste.contractor(contractor_id);


--
-- Name: collection_schedules waste_collection_schedules_tmn_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.collection_schedules
    ADD CONSTRAINT waste_collection_schedules_tmn_id_foreign FOREIGN KEY (tmn_id) REFERENCES waste.taman(tmn_id);


--
-- Name: complaints waste_complaints_category_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints
    ADD CONSTRAINT waste_complaints_category_id_foreign FOREIGN KEY (category_id) REFERENCES waste.complaint_categories(category_id);


--
-- Name: complaints waste_complaints_contractor_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints
    ADD CONSTRAINT waste_complaints_contractor_id_foreign FOREIGN KEY (contractor_id) REFERENCES waste.contractor(contractor_id);


--
-- Name: complaints waste_complaints_status_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints
    ADD CONSTRAINT waste_complaints_status_id_foreign FOREIGN KEY (status_id) REFERENCES waste.complaint_status(status_id);


--
-- Name: complaints waste_complaints_user_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.complaints
    ADD CONSTRAINT waste_complaints_user_id_foreign FOREIGN KEY (user_id) REFERENCES staff.authority_user(user_id);


--
-- Name: contractor waste_contractor_authority_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor
    ADD CONSTRAINT waste_contractor_authority_id_foreign FOREIGN KEY (authority_id) REFERENCES public.authorities(authority_id);


--
-- Name: contractor waste_contractor_category_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor
    ADD CONSTRAINT waste_contractor_category_id_foreign FOREIGN KEY (category_id) REFERENCES waste.contractor_categories(category_id);


--
-- Name: contractor waste_contractor_pic_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.contractor
    ADD CONSTRAINT waste_contractor_pic_id_foreign FOREIGN KEY (pic_id) REFERENCES waste."contractor_PIC"(pic_id);


--
-- Name: notification waste_notification_authority_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.notification
    ADD CONSTRAINT waste_notification_authority_id_foreign FOREIGN KEY (authority_id) REFERENCES public.authorities(authority_id);


--
-- Name: notification waste_notification_contractor_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.notification
    ADD CONSTRAINT waste_notification_contractor_id_foreign FOREIGN KEY (contractor_id) REFERENCES waste.contractor(contractor_id);


--
-- Name: sensors waste_sensors_authority_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.sensors
    ADD CONSTRAINT waste_sensors_authority_id_foreign FOREIGN KEY (authority_id) REFERENCES public.authorities(authority_id);


--
-- Name: tasks waste_tasks_authority_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT waste_tasks_authority_id_foreign FOREIGN KEY (authority_id) REFERENCES public.authorities(authority_id);


--
-- Name: tasks waste_tasks_contractor_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT waste_tasks_contractor_id_foreign FOREIGN KEY (contractor_id) REFERENCES waste.contractor(contractor_id);


--
-- Name: tasks waste_tasks_sensor_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT waste_tasks_sensor_id_foreign FOREIGN KEY (sensor_id) REFERENCES waste.sensors(sensor_id);


--
-- Name: tasks waste_tasks_source_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT waste_tasks_source_id_foreign FOREIGN KEY (source_id) REFERENCES waste.task_sources(source_id);


--
-- Name: tasks waste_tasks_status_id_foreign; Type: FK CONSTRAINT; Schema: waste; Owner: -
--

ALTER TABLE ONLY waste.tasks
    ADD CONSTRAINT waste_tasks_status_id_foreign FOREIGN KEY (status_id) REFERENCES waste.task_status(status_id);


--
-- PostgreSQL database dump complete
--


