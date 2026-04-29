import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function GtcPixelCreate({ showForm, handleClose, createOffer }) {

    const [name, setName] = useState('');
    const [url, setUrl] = useState('');

    return <Modal show={showForm} onHide={handleClose} >
        <Modal.Header closeButton>
            <Modal.Title>Добавить оффер</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Название</label>
                <input type="text" className="form-control" id="botName" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Ссылка</label>
                <input type="text" className="form-control" id="botToken" name="token"
                       value={url} onChange={e => setUrl(e.target.value)} required/>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={handleClose}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createOffer(name, url)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}