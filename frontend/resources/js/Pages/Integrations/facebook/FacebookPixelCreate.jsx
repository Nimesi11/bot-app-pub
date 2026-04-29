import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function FacebookPixelCreate({ showForm, handleClose, createPixel }) {

    const [name, setName] = useState('');
    const [pixelId, setPixelId] = useState('');
    const [token, setToken] = useState('');
    const [keitaroDomain, setKeitaroDomain] = useState('');
    const [keitaroToken, setKeitaroToken] = useState('');
    const [sub1, setSub1] = useState('');
    const [sub2, setSub2] = useState('');
    const [sub3, setSub3] = useState('');

    return <Modal show={showForm} onHide={handleClose} >
        <Modal.Header closeButton>
            <Modal.Title>Добавить пиксель</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Название</label>
                <input type="text" className="form-control" id="botName" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Пиксель</label>
                <input type="text" className="form-control" id="botToken" name="pixel"
                       value={pixelId} onChange={e => setPixelId(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Токен пикселя</label>
                <input type="password" className="form-control" id="botToken" name="token"
                       value={token} onChange={e => setToken(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Keitaro домен</label>
                <input type="text" className="form-control" id="botToken" name="keitaroDomain"
                       value={keitaroDomain} onChange={e => setKeitaroDomain(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botTimezone">Keitaro token</label>
                <input type="password" className="form-control" id="botToken" name="keitaroToken"
                       value={keitaroToken} onChange={e => setKeitaroToken(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub1</label>
                <input type="text" className="form-control" id="botToken" name="sub1"
                       value={sub1} onChange={e => setSub1(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub2</label>
                <input type="text" className="form-control" id="botToken" name="sub2"
                       value={sub2} onChange={e => setSub2(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub3</label>
                <input type="text" className="form-control" id="botToken" name="sub3"
                       value={sub3} onChange={e => setSub3(e.target.value)} required/>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={handleClose}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createPixel(name, pixelId, token, keitaroDomain, keitaroToken, sub1, sub2, sub3)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}